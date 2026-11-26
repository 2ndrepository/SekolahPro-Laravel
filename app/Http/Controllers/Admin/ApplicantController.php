<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Applicant;
use App\Models\ApplicantDocument;
use App\Models\Classroom;
use App\Models\Major;
use App\Models\PpdbBatch;
use App\Models\PpdbTrack;
use App\Services\PaymentService;
use App\Services\PpdbService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicantController extends Controller
{
    public function __construct(private PpdbService $ppdb, private PaymentService $payments) {}

    private function query(Request $r)
    {
        $q = trim((string) $r->query('q'));

        return Applicant::query()->with(['track', 'major', 'batch', 'year'])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('full_name', 'like', "%{$q}%")->orWhere('registration_no', 'like', "%{$q}%")
                ->orWhere('nisn', 'like', "%{$q}%")->orWhere('school_origin', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->when($r->filled('status'), fn ($w) => $w->where('status', $r->query('status')))
            ->when($r->filled('track_id'), fn ($w) => $w->where('track_id', $r->query('track_id')))
            ->when($r->filled('major_id'), fn ($w) => $w->where('major_id', $r->query('major_id')))
            ->when($r->filled('batch_id'), fn ($w) => $w->where('batch_id', $r->query('batch_id')))
            ->when($r->filled('year'), fn ($w) => $w->where('academic_year_id', $r->query('year')));
    }

    public function index(Request $request)
    {
        $year = $request->filled('year') ? (int) $request->query('year') : null;
        $base = Applicant::query()->when($year, fn ($w) => $w->where('academic_year_id', $year));
        $statusCounts = (clone $base)->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');

        $sort = in_array($request->query('sort'), ['full_name', 'registration_no', 'final_score', 'submitted_at', 'avg_score'], true) ? $request->query('sort') : 'id';
        $dir = $request->query('dir') === 'asc' ? 'asc' : 'desc';
        $items = $this->query($request)->orderBy($sort, $dir)->paginate((int) setting('per_page', 15))->withQueryString();

        return view('ppdb.applicants', [
            'items' => $items, 'statusCounts' => $statusCounts, 'total' => $statusCounts->sum(),
            'tracks' => PpdbTrack::orderBy('sort_order')->pluck('name', 'id'), 'majors' => Major::orderBy('name')->pluck('name', 'id'),
            'batches' => PpdbBatch::orderByDesc('start_date')->pluck('name', 'id'), 'years' => AcademicYear::orderByDesc('start_date')->pluck('name', 'id'),
            'q' => trim((string) $request->query('q')), 'sort' => $sort, 'dir' => $dir,
        ]);
    }

    public function show(int $id)
    {
        $a = Applicant::with(['track', 'major', 'major2', 'batch', 'year', 'user', 'verifier', 'student.classroom', 'documents.type', 'histories.user', 'payments.type'])->findOrFail($id);
        $docs = $this->ppdb->documentStatus($a);

        return view('ppdb.applicant-show', [
            'a' => $a, 'docs' => $docs, 'canVerify' => auth()->user()->can('ppdb.verify'), 'canSelect' => auth()->user()->can('ppdb.select'),
            'canEnroll' => auth()->user()->can('ppdb.enroll'), 'tracks' => PpdbTrack::orderBy('sort_order')->pluck('name', 'id'), 'majors' => Major::orderBy('name')->pluck('name', 'id'),
            'classrooms' => Classroom::where('is_active', true)->where('grade', 10)->withCount('activeStudents')->orderByDesc('academic_year_id')->orderBy('name')->get(),
        ]);
    }

    public function verify(Request $request, int $id)
    {
        $data = $request->validate(['result' => ['required', 'in:verified,revision,rejected'], 'note' => ['nullable', 'string', 'max:1000']]);
        $a = $this->ppdb->verify(Applicant::findOrFail($id), $data['result'], $data['note'] ?? null, $request->user());

        return back()->with('success', 'Hasil verifikasi disimpan: '.$a->statusLabel().'.');
    }

    public function document(Request $request, int $id, int $doc)
    {
        $data = $request->validate(['status' => ['required', 'in:valid,invalid,pending'], 'note' => ['nullable', 'string', 'max:255']]);
        abort_unless(ApplicantDocument::where('applicant_id', $id)->where('id', $doc)->exists(), 404);
        $this->ppdb->validateDocument($doc, $data['status'], $data['note'] ?? null);

        return back()->with('success', 'Status dokumen diperbarui.');
    }

    public function viewDocument(int $doc)
    {
        $d = ApplicantDocument::findOrFail($doc);
        $path = private_path($d->file);
        abort_unless($path, 404);

        return response()->file($path, ['Content-Disposition' => 'inline; filename="'.addslashes($d->original_name ?: basename($path)).'"']);
    }

    public function score(Request $request, int $id)
    {
        $data = $request->validate(['test_score' => ['nullable', 'numeric', 'min:0', 'max:100']], [], ['test_score' => 'nilai tes']);
        $this->ppdb->setTestScore(Applicant::findOrFail($id), isset($data['test_score']) ? (float) $data['test_score'] : null);

        return back()->with('success', 'Nilai tes disimpan dan nilai akhir dihitung ulang.');
    }

    public function decide(Request $request, int $id)
    {
        $data = $request->validate(['decision' => ['required', 'in:accepted,waitlist,declined'], 'note' => ['nullable', 'string', 'max:500']]);
        $this->ppdb->decide(Applicant::findOrFail($id), $data['decision'], $data['note'] ?? null, $request->user());

        return back()->with('success', 'Keputusan seleksi disimpan.');
    }

    public function enroll(Request $request, int $id)
    {
        $data = $request->validate(['classroom_id' => ['nullable', 'exists:classrooms,id']]);
        $student = $this->ppdb->enroll(Applicant::findOrFail($id), $data['classroom_id'] ?? null, $request->user());

        return back()->with('success', "Daftar ulang selesai. NIS siswa: {$student->nis}.");
    }

    public function update(Request $request, int $id)
    {
        $a = Applicant::findOrFail($id);
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'nisn' => ['nullable', 'string', 'max:20'], 'nik' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:L,P'], 'phone' => ['nullable', 'string', 'max:30'],
            'school_origin' => ['nullable', 'string', 'max:150'], 'avg_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'distance_km' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'achievement_level' => ['required', Rule::in(array_keys(Applicant::LEVELS))], 'achievement_title' => ['nullable', 'string', 'max:150'],
            'track_id' => ['required', 'exists:ppdb_tracks,id'], 'major_id' => ['required', 'exists:majors,id'], 'major2_id' => ['nullable', 'exists:majors,id'],
        ], [], ['full_name' => 'nama lengkap', 'avg_score' => 'nilai rapor']);
        if (in_array($a->status, ['accepted', 'enrolled'], true) && ((int) $data['major_id'] !== (int) $a->major_id || (int) $data['track_id'] !== (int) $a->track_id)) {
            throw new \DomainException('Jurusan / jalur tidak dapat diubah setelah pendaftar diterima (mempengaruhi kuota).');
        }
        $a->fill($data);
        $a->final_score = $a->computeScore();
        $a->save();
        $this->ppdb->log($a, null, 'Data pendaftar dikoreksi oleh panitia');

        return back()->with('success', 'Data pendaftar berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $a = Applicant::with('documents')->findOrFail($id);
        if (! in_array($a->status, ['draft', 'withdrawn', 'rejected'], true)) {
            throw new \DomainException('Hanya pendaftar berstatus Draft, Ditolak, atau Mengundurkan Diri yang dapat dihapus.');
        }
        foreach ($a->documents as $d) {
            delete_private($d->file);
        }
        $a->payments()->delete();
        $a->delete();

        return redirect()->route('applicants.index')->with('success', 'Data pendaftar dihapus.');
    }

    public function print(int $id)
    {
        $a = Applicant::with(['track', 'major', 'major2', 'batch', 'year', 'documents.type'])->findOrFail($id);

        return view('ppdb.print-form', ['a' => $a]);
    }

    public function export(Request $request)
    {
        activity('export', 'Mengekspor data pendaftar PPDB (CSV)');
        $query = $this->query($request)->orderBy('id');
        $header = ['No. Pendaftaran', 'Nama Lengkap', 'NISN', 'NIK', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Alamat', 'Kota', 'No. HP', 'Email', 'Asal Sekolah', 'Rata-rata Rapor', 'Nilai Tes', 'Nilai Akhir',
            'Jalur', 'Jurusan Pilihan 1', 'Jarak (km)', 'Prestasi', 'Nama Ayah', 'Nama Ibu', 'HP Orang Tua', 'Gelombang', 'Status', 'Peringkat', 'Tanggal Kirim'];

        return response()->streamDownload(function () use ($query, $header) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header, ';');
            foreach ($query->lazyById(500) as $a) {
                fputcsv($out, [$a->registration_no, $a->full_name, $a->nisn, $a->nik, gender_label($a->gender), $a->birth_place, $a->birth_date?->format('Y-m-d'), $a->address, $a->city, $a->phone, $a->email,
                    $a->school_origin, $a->avg_score, $a->test_score, $a->final_score, $a->track?->name, $a->major?->name, $a->distance_km, $a->achievement_title ? $a->achievement_title.' ('.$a->levelLabel().')' : '',
                    $a->father_name, $a->mother_name, $a->parent_phone, $a->batch?->name, $a->statusLabel(), $a->rank, $a->submitted_at?->format('Y-m-d H:i')], ';');
            }
            fclose($out);
        }, 'pendaftar-ppdb-'.date('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
