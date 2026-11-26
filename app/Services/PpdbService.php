<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Applicant;
use App\Models\ApplicantHistory;
use App\Models\Classroom;
use App\Models\DocumentType;
use App\Models\Payment;
use App\Models\PpdbBatch;
use App\Models\PpdbQuota;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Alur PPDB: kirim formulir -> verifikasi -> seleksi berbasis kuota -> pengumuman -> daftar ulang menjadi siswa.
 * Pelanggaran aturan bisnis dilempar sebagai DomainException (otomatis tampil sebagai pesan error).
 */
class PpdbService
{
    public function __construct(private PaymentService $payments) {}

    public function log(Applicant $a, ?string $status, string $title, ?string $note = null, ?User $by = null): void
    {
        ApplicantHistory::create(['applicant_id' => $a->id, 'user_id' => ($by ?? auth()->user())?->id, 'status' => $status, 'title' => $title, 'note' => $note]);
    }

    // ------------------------------------------------------------------ kelengkapan & pengiriman

    /** Daftar jenis dokumen yang berlaku bagi pendaftar + dokumen wajib yang belum diunggah. */
    public function documentStatus(Applicant $a): array
    {
        $types = DocumentType::forTrack($a->track_id)->orderBy('sort_order')->get();
        $uploaded = $a->documents()->get()->keyBy('document_type_id');
        $missing = $types->filter(fn ($t) => $t->is_required && ! $uploaded->has($t->id));

        return ['types' => $types, 'uploaded' => $uploaded, 'missing' => $missing];
    }

    public function missingFields(Applicant $a): array
    {
        $required = [
            'full_name' => 'Nama lengkap', 'nisn' => 'NISN', 'nik' => 'NIK', 'gender' => 'Jenis kelamin', 'birth_place' => 'Tempat lahir',
            'birth_date' => 'Tanggal lahir', 'religion' => 'Agama', 'address' => 'Alamat', 'city' => 'Kota/Kabupaten', 'phone' => 'No. HP',
            'school_origin' => 'Asal sekolah', 'school_grad_year' => 'Tahun lulus', 'avg_score' => 'Nilai rata-rata rapor',
            'father_name' => 'Nama ayah', 'mother_name' => 'Nama ibu', 'parent_phone' => 'No. HP orang tua',
            'track_id' => 'Jalur pendaftaran', 'major_id' => 'Pilihan jurusan',
        ];
        $missing = [];
        foreach ($required as $f => $label) {
            if (blank($a->{$f})) {
                $missing[] = $label;
            }
        }
        $track = $a->track;
        if ($track && str_contains(strtoupper($track->code), 'ZONASI') && blank($a->distance_km)) {
            $missing[] = 'Jarak rumah ke sekolah (jalur zonasi)';
        }
        if ($track && str_contains(strtoupper($track->code), 'PRESTASI') && ($a->achievement_level === 'none' || blank($a->achievement_title))) {
            $missing[] = 'Data prestasi (jalur prestasi)';
        }

        return $missing;
    }

    public function submit(Applicant $a): Applicant
    {
        return DB::transaction(function () use ($a) {
            $a = Applicant::with(['batch', 'year'])->lockForUpdate()->findOrFail($a->id);
            if (! $a->isEditable()) {
                throw new \DomainException('Pendaftaran sudah dikirim dan tidak dapat dikirim ulang.');
            }
            if (! $a->batch?->isOpen() && $a->status === 'draft') {
                throw new \DomainException('Masa pendaftaran gelombang ini sudah ditutup atau belum dibuka.');
            }
            if ($missing = $this->missingFields($a)) {
                throw new \DomainException('Formulir belum lengkap: '.implode(', ', array_slice($missing, 0, 6)).(count($missing) > 6 ? ', …' : '').'.');
            }
            $docs = $this->documentStatus($a);
            if ($docs['missing']->isNotEmpty()) {
                throw new \DomainException('Dokumen wajib belum diunggah: '.$docs['missing']->pluck('name')->implode(', ').'.');
            }

            $resubmit = $a->status === 'revision';
            if (! $a->registration_no) {
                $yr = substr($a->year->name, 0, 4);
                $a->registration_no = sprintf('PPDB-%s-%04d', $yr, next_seq("ppdb-{$yr}"));
            }
            $a->forceFill(['status' => 'submitted', 'submitted_at' => now(), 'final_score' => $a->computeScore()])->save();
            // dokumen yang pernah ditolak kembali menunggu pemeriksaan
            $a->documents()->where('status', 'invalid')->update(['status' => 'pending']);
            $this->log($a, 'submitted', $resubmit ? 'Perbaikan dikirim ulang' : 'Pendaftaran dikirim', null, $a->user);
            $this->payments->invoiceForApplicant($a, 'registration');
            notify_roles(['panitia', 'ketua_ppdb'], $resubmit ? 'Pendaftar mengirim perbaikan' : 'Pendaftar baru menunggu verifikasi', "{$a->full_name} · {$a->registration_no}", route('applicants.show', $a->id), 'users', 'sky');

            return $a;
        });
    }

    // ------------------------------------------------------------------ verifikasi

    public function verify(Applicant $a, string $result, ?string $note, User $by): Applicant
    {
        if (! in_array($result, ['verified', 'revision', 'rejected'], true)) {
            throw new \DomainException('Hasil verifikasi tidak dikenali.');
        }

        return DB::transaction(function () use ($a, $result, $note, $by) {
            $a = Applicant::with(['documents', 'batch'])->lockForUpdate()->findOrFail($a->id);
            if (! in_array($a->status, ['submitted', 'revision', 'verified'], true)) {
                throw new \DomainException('Pendaftar berstatus "'.$a->statusLabel().'" tidak dapat diverifikasi.');
            }
            if ($result !== 'verified' && blank($note)) {
                throw new \DomainException('Catatan wajib diisi untuk hasil Perlu Perbaikan / Ditolak.');
            }
            if ($result === 'verified') {
                $docs = $this->documentStatus($a);
                if ($docs['missing']->isNotEmpty()) {
                    throw new \DomainException('Dokumen wajib belum lengkap: '.$docs['missing']->pluck('name')->implode(', ').'.');
                }
                $bad = $a->documents->whereIn('status', ['pending', 'invalid']);
                if ($bad->isNotEmpty()) {
                    throw new \DomainException('Masih ada dokumen yang belum divalidasi / tidak valid. Periksa dan tandai valid terlebih dahulu.');
                }
                if (setting('ppdb_require_fee_verify', '1') === '1' && ! $this->payments->isApplicantPaid($a, 'registration')) {
                    throw new \DomainException('Biaya pendaftaran belum lunas. Verifikasi pembayaran terlebih dahulu.');
                }
            }
            $a->forceFill([
                'status' => $result, 'verified_by' => $by->id, 'verified_at' => now(), 'verification_note' => $note,
                'final_score' => $a->computeScore(),
            ])->save();
            $label = ['verified' => 'Berkas terverifikasi', 'revision' => 'Perlu perbaikan berkas', 'rejected' => 'Pendaftaran ditolak'][$result];
            $this->log($a, $result, $label, $note, $by);
            activity('ppdb', "{$label}: {$a->full_name} ({$a->registration_no})", $a);
            notify($a->user_id, $label, $note ?: 'Silakan cek status pendaftaran Anda di portal.', route('portal.home'), 'clipboard-check', $result === 'verified' ? 'emerald' : ($result === 'revision' ? 'amber' : 'rose'));

            return $a;
        });
    }

    public function validateDocument(int $docId, string $status, ?string $note): void
    {
        $doc = \App\Models\ApplicantDocument::with('applicant')->findOrFail($docId);
        if (! in_array($status, ['valid', 'invalid', 'pending'], true)) {
            throw new \DomainException('Status dokumen tidak valid.');
        }
        if ($status === 'invalid' && blank($note)) {
            throw new \DomainException('Isi alasan bila dokumen ditandai tidak valid.');
        }
        $doc->update(['status' => $status, 'note' => $status === 'valid' ? null : $note]);
        $this->log($doc->applicant, null, "Dokumen {$doc->type?->name}: ".(\App\Models\ApplicantDocument::STATUSES[$status][0]), $note);
    }

    public function setTestScore(Applicant $a, ?float $score): void
    {
        if ($score !== null && ($score < 0 || $score > 100)) {
            throw new \DomainException('Nilai tes harus antara 0 – 100.');
        }
        $a->test_score = $score;
        $a->final_score = $a->computeScore();
        $a->save();
        $this->log($a, null, 'Nilai tes seleksi diinput', $score === null ? 'Dihapus' : "Nilai tes: {$score}");
    }

    // ------------------------------------------------------------------ seleksi & kuota

    private function rankSort(Collection $group, bool $zonasi): Collection
    {
        return $group->sort(function (Applicant $x, Applicant $y) use ($zonasi) {
            if ($zonasi) {
                $dx = $x->distance_km === null ? PHP_INT_MAX : (float) $x->distance_km;
                $dy = $y->distance_km === null ? PHP_INT_MAX : (float) $y->distance_km;
                if ($dx !== $dy) {
                    return $dx <=> $dy;
                }
            }
            if ((float) $x->final_score !== (float) $y->final_score) {
                return (float) $y->final_score <=> (float) $x->final_score;
            }

            return strcmp((string) $x->submitted_at, (string) $y->submitted_at);
        })->values();
    }

    /**
     * Rencana seleksi (tidak menulis apa pun). Kandidat: pendaftar terverifikasi + cadangan + tidak diterima.
     * Pass 1: pilihan pertama per jurusan x jalur. Pass 2: pilihan kedua untuk yang belum mendapat kursi.
     *
     * @return array{rows: array, decisions: array}
     */
    public function plan(AcademicYear $year): array
    {
        $quotas = PpdbQuota::with(['major', 'track'])->where('academic_year_id', $year->id)->get()->keyBy(fn ($q) => $q->major_id.'-'.$q->track_id);
        $pool = Applicant::with('track')->where('academic_year_id', $year->id)->whereIn('status', ['verified', 'waitlist', 'declined'])->get();
        $seatsTaken = Applicant::where('academic_year_id', $year->id)->whereIn('status', Applicant::SEAT_STATUSES)
            ->selectRaw('major_id, track_id, count(*) c')->groupBy('major_id', 'track_id')->get()->keyBy(fn ($r) => $r->major_id.'-'.$r->track_id);

        $free = [];
        foreach ($quotas as $k => $q) {
            $free[$k] = max(0, $q->quota - (int) ($seatsTaken[$k]->c ?? 0));
        }
        $accepted = [];   // applicant id => [major_id, via second choice?]
        $rank = [];

        foreach ([1, 2] as $pass) {
            $groups = $pool->reject(fn ($a) => isset($accepted[$a->id]))
                ->filter(fn ($a) => $pass === 1 ? $a->major_id : $a->major2_id)
                ->groupBy(fn ($a) => ($pass === 1 ? $a->major_id : $a->major2_id).'-'.$a->track_id);
            foreach ($groups as $key => $group) {
                $zonasi = str_contains(strtoupper((string) $group->first()->track?->code), 'ZONASI');
                $sorted = $this->rankSort($group, $zonasi);
                $slots = $free[$key] ?? 0;
                foreach ($sorted as $i => $a) {
                    if ($pass === 1) {
                        $rank[$a->id] = $i + 1;
                    }
                    if ($i < $slots) {
                        $accepted[$a->id] = ['major_id' => $pass === 1 ? $a->major_id : $a->major2_id, 'second' => $pass === 2];
                    }
                }
                $free[$key] = max(0, $slots - $sorted->count());
            }
        }

        // Cadangan: peringkat teratas per jurusan x jalur (persentase dari kuota) di antara yang tidak diterima
        $waitPct = (int) setting('ppdb_waitlist_percent', 30);
        $decisions = [];
        $rejectedGroups = $pool->reject(fn ($a) => isset($accepted[$a->id]))->groupBy(fn ($a) => $a->major_id.'-'.$a->track_id);
        $waitIds = [];
        foreach ($rejectedGroups as $key => $group) {
            $q = $quotas[$key] ?? null;
            $limit = $q ? (int) ceil($q->quota * $waitPct / 100) : 0;
            $zonasi = str_contains(strtoupper((string) $group->first()->track?->code), 'ZONASI');
            foreach ($this->rankSort($group, $zonasi)->take($limit) as $a) {
                $waitIds[$a->id] = true;
            }
        }
        foreach ($pool as $a) {
            if (isset($accepted[$a->id])) {
                $decisions[$a->id] = ['status' => 'accepted'] + $accepted[$a->id];
            } else {
                $decisions[$a->id] = ['status' => isset($waitIds[$a->id]) ? 'waitlist' : 'declined', 'major_id' => $a->major_id, 'second' => false];
            }
            $decisions[$a->id]['rank'] = $rank[$a->id] ?? null;
        }

        // ringkasan per kuota
        $rows = [];
        foreach ($quotas as $key => $q) {
            $ids = $pool->filter(fn ($a) => ($decisions[$a->id]['major_id'] ?? $a->major_id) == $q->major_id && $a->track_id == $q->track_id)->pluck('id');
            $rows[] = [
                'major' => $q->major->name, 'track' => $q->track->name, 'quota' => $q->quota, 'taken' => (int) ($seatsTaken[$key]->c ?? 0),
                'candidates' => $pool->where('major_id', $q->major_id)->where('track_id', $q->track_id)->count(),
                'accepted' => $ids->filter(fn ($id) => $decisions[$id]['status'] === 'accepted')->count(),
                'waitlist' => $ids->filter(fn ($id) => $decisions[$id]['status'] === 'waitlist')->count(),
                'declined' => $ids->filter(fn ($id) => $decisions[$id]['status'] === 'declined')->count(),
            ];
        }
        $noQuota = $pool->filter(fn ($a) => ! isset($quotas[$a->major_id.'-'.$a->track_id]) && ! isset($accepted[$a->id]))->count();

        return ['rows' => $rows, 'decisions' => $decisions, 'pool' => $pool->count(), 'no_quota' => $noQuota];
    }

    /** Terapkan seleksi otomatis (atomik; kuota dikunci selama proses). */
    public function runSelection(AcademicYear $year, User $by): array
    {
        return DB::transaction(function () use ($year, $by) {
            PpdbQuota::where('academic_year_id', $year->id)->lockForUpdate()->get();
            Applicant::where('academic_year_id', $year->id)->whereIn('status', ['verified', 'waitlist', 'declined'])->lockForUpdate()->get();

            $plan = $this->plan($year);
            $counts = ['accepted' => 0, 'waitlist' => 0, 'declined' => 0];
            foreach ($plan['decisions'] as $id => $d) {
                $a = Applicant::find($id);
                $update = ['status' => $d['status'], 'rank' => $d['rank'], 'decided_at' => now()];
                if ($d['status'] === 'accepted' && $d['second']) {
                    $update['major2_id'] = $a->major_id;
                    $update['major_id'] = $d['major_id'];
                }
                if ($a->status !== $d['status'] || $a->rank !== $d['rank'] || ! empty($update['major_id'])) {
                    $a->forceFill($update)->save();
                    if ($a->wasChanged('status')) {
                        $this->log($a, $d['status'], 'Hasil seleksi otomatis: '.Applicant::STATUSES[$d['status']][0].($d['second'] ? ' (pilihan kedua)' : ''), $d['rank'] ? "Peringkat {$d['rank']}" : null, $by);
                    }
                }
                $counts[$d['status']]++;
            }
            activity('ppdb', "Menjalankan seleksi otomatis TA {$year->name}: {$counts['accepted']} diterima, {$counts['waitlist']} cadangan, {$counts['declined']} tidak diterima");

            return $counts + ['rows' => $plan['rows']];
        });
    }

    /** Penetapan manual per pendaftar (mengoreksi hasil otomatis) dengan pengecekan kuota. */
    public function decide(Applicant $a, string $decision, ?string $note, User $by): Applicant
    {
        if (! in_array($decision, ['accepted', 'waitlist', 'declined'], true)) {
            throw new \DomainException('Keputusan tidak dikenali.');
        }

        return DB::transaction(function () use ($a, $decision, $note, $by) {
            $a = Applicant::lockForUpdate()->findOrFail($a->id);
            if (! in_array($a->status, ['verified', 'accepted', 'waitlist', 'declined'], true)) {
                throw new \DomainException('Hanya pendaftar terverifikasi yang dapat diputuskan hasil seleksinya.');
            }
            if ($decision === 'accepted' && $a->status !== 'accepted') {
                $quota = PpdbQuota::where(['academic_year_id' => $a->academic_year_id, 'major_id' => $a->major_id, 'track_id' => $a->track_id])->lockForUpdate()->first();
                if (! $quota) {
                    throw new \DomainException('Kuota untuk jurusan & jalur pendaftar ini belum diatur.');
                }
                if ($quota->taken() >= $quota->quota) {
                    throw new \DomainException("Kuota penuh ({$quota->taken()}/{$quota->quota}). Tambah kuota atau tolak pendaftar lain terlebih dahulu.");
                }
            }
            if ($a->status === 'enrolled') {
                throw new \DomainException('Pendaftar sudah daftar ulang.');
            }
            $a->forceFill(['status' => $decision, 'decided_at' => now(), 'decision_note' => $note])->save();
            $this->log($a, $decision, 'Keputusan manual: '.Applicant::STATUSES[$decision][0], $note, $by);
            activity('ppdb', 'Keputusan manual '.Applicant::STATUSES[$decision][0].": {$a->full_name}", $a);
            if ($decision === 'accepted' && $a->batch?->is_announced) {
                $this->payments->invoiceForApplicant($a, 'reregistration');
                notify($a->user_id, 'Selamat! Anda diterima 🎉', 'Silakan lakukan daftar ulang melalui portal pendaftar.', route('portal.home'), 'party-popper', 'emerald');
            }

            return $a;
        });
    }

    public function resetSelection(AcademicYear $year, User $by): int
    {
        return DB::transaction(function () use ($year, $by) {
            $batchAnnounced = PpdbBatch::where('academic_year_id', $year->id)->where('is_announced', true)->exists();
            if ($batchAnnounced) {
                throw new \DomainException('Hasil seleksi sudah diumumkan. Batalkan pengumuman terlebih dahulu sebelum mengulang seleksi.');
            }
            $n = Applicant::where('academic_year_id', $year->id)->whereIn('status', ['accepted', 'waitlist', 'declined'])
                ->update(['status' => 'verified', 'rank' => null, 'decided_at' => null, 'decision_note' => null]);
            activity('ppdb', "Mengulang seleksi TA {$year->name}: {$n} pendaftar dikembalikan ke terverifikasi");

            return $n;
        });
    }

    // ------------------------------------------------------------------ pengumuman

    public function announce(PpdbBatch $batch, bool $publish, User $by): int
    {
        return DB::transaction(function () use ($batch, $publish, $by) {
            $batch = PpdbBatch::lockForUpdate()->findOrFail($batch->id);
            if ($publish && $batch->is_announced) {
                throw new \DomainException('Hasil gelombang ini sudah diumumkan.');
            }
            if ($publish) {
                $pending = Applicant::where('batch_id', $batch->id)->where('status', 'verified')->count();
                if ($pending > 0) {
                    throw new \DomainException("Masih ada {$pending} pendaftar terverifikasi yang belum diseleksi. Jalankan seleksi terlebih dahulu.");
                }
            }
            $batch->update(['is_announced' => $publish, 'announced_at' => $publish ? now() : null]);
            $count = 0;
            if ($publish) {
                $applicants = Applicant::where('batch_id', $batch->id)->whereIn('status', ['accepted', 'waitlist', 'declined'])->get();
                foreach ($applicants as $a) {
                    $count++;
                    if ($a->status === 'accepted') {
                        $this->payments->invoiceForApplicant($a, 'reregistration');
                        notify($a->user_id, 'Selamat! Anda diterima 🎉', 'Hasil seleksi PPDB telah diumumkan. Lakukan daftar ulang melalui portal pendaftar.', route('portal.home'), 'party-popper', 'emerald');
                    } else {
                        notify($a->user_id, 'Hasil seleksi PPDB diumumkan', 'Silakan cek hasil seleksi Anda di portal pendaftar.', route('portal.home'), 'megaphone', $a->status === 'waitlist' ? 'amber' : 'slate');
                    }
                }
            }
            activity('ppdb', ($publish ? 'Mengumumkan' : 'Membatalkan pengumuman').' hasil seleksi '.$batch->name);

            return $count;
        });
    }

    // ------------------------------------------------------------------ daftar ulang

    public function nextNis(int $year): string
    {
        return $year.str_pad((string) next_seq("nis-{$year}"), 4, '0', STR_PAD_LEFT);
    }

    /** Daftar ulang: pendaftar diterima menjadi siswa (NIS otomatis), opsional langsung ditempatkan di kelas. */
    public function enroll(Applicant $a, ?int $classroomId, User $by): Student
    {
        return DB::transaction(function () use ($a, $classroomId, $by) {
            $a = Applicant::with(['batch', 'year'])->lockForUpdate()->findOrFail($a->id);
            if ($a->status !== 'accepted') {
                throw new \DomainException('Hanya pendaftar berstatus Diterima yang dapat didaftar-ulang.');
            }
            if (! $a->batch?->is_announced) {
                throw new \DomainException('Hasil seleksi belum diumumkan.');
            }
            if (! $this->payments->isApplicantPaid($a, 'reregistration')) {
                throw new \DomainException('Biaya daftar ulang belum lunas.');
            }
            if ($classroomId) {
                $class = Classroom::lockForUpdate()->findOrFail($classroomId);
                if ($class->activeStudents()->count() >= $class->capacity) {
                    throw new \DomainException("Kelas {$class->name} sudah penuh.");
                }
            }
            $yr = (int) substr($a->year->name, 0, 4);
            $student = Student::create([
                'nis' => $this->nextNis($yr), 'nisn' => $a->nisn, 'name' => $a->full_name, 'gender' => $a->gender ?: 'L',
                'birth_place' => $a->birth_place, 'birth_date' => $a->birth_date, 'religion' => $a->religion,
                'address' => trim($a->address.' '.$a->village.' '.$a->district.' '.$a->city), 'phone' => $a->phone, 'email' => $a->email,
                'father_name' => $a->father_name, 'mother_name' => $a->mother_name, 'guardian_name' => $a->guardian_name,
                'parent_phone' => $a->parent_phone, 'parent_job' => $a->father_job, 'photo' => $a->photo,
                'major_id' => $a->major_id, 'classroom_id' => $classroomId, 'entry_year' => $yr, 'status' => 'active', 'applicant_id' => $a->id,
            ]);
            $a->forceFill(['status' => 'enrolled', 'enrolled_at' => now(), 'student_id' => $student->id])->save();
            // tagihan daftar ulang yang sudah lunas dihubungkan ke siswa
            Payment::where('applicant_id', $a->id)->update(['student_id' => $student->id]);
            $this->log($a, 'enrolled', 'Daftar ulang selesai — NIS '.$student->nis, null, $by);
            activity('ppdb', "Daftar ulang: {$a->full_name} menjadi siswa NIS {$student->nis}", $a);
            notify($a->user_id, 'Daftar ulang selesai ✔', "Selamat bergabung! NIS Anda: {$student->nis}.", route('portal.home'), 'graduation-cap', 'emerald');

            return $student;
        });
    }

    public function withdraw(Applicant $a, ?string $reason): Applicant
    {
        return DB::transaction(function () use ($a, $reason) {
            $a = Applicant::lockForUpdate()->findOrFail($a->id);
            if (in_array($a->status, ['enrolled', 'withdrawn'], true)) {
                throw new \DomainException('Pendaftaran tidak dapat diundurkan pada status ini.');
            }
            $a->forceFill(['status' => 'withdrawn'])->save();
            Payment::where('applicant_id', $a->id)->whereIn('status', ['unpaid', 'rejected'])->update(['status' => 'cancelled']);
            $this->log($a, 'withdrawn', 'Mengundurkan diri', $reason, $a->user);
            notify_roles(['panitia', 'ketua_ppdb'], 'Pendaftar mengundurkan diri', "{$a->full_name} · {$a->registration_no}", route('applicants.show', $a->id), 'users', 'amber');

            return $a;
        });
    }
}
