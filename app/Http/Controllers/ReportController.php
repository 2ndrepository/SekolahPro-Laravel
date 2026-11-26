<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Alumnus;
use App\Models\Applicant;
use App\Models\Archive;
use App\Models\Book;
use App\Models\Classroom;
use App\Models\Complaint;
use App\Models\Event;
use App\Models\Loan;
use App\Models\Major;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\PpdbQuota;
use App\Models\PpdbTrack;
use App\Models\Student;
use App\Models\Teacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Pusat laporan: tampilan HTML, ekspor CSV, dan PDF ber-kop sekolah. */
class ReportController extends Controller
{
    // [judul, deskripsi, ikon, warna, permission domain]
    public const REPORTS = [
        'ppdb-summary' => ['Rekap PPDB per Jurusan & Jalur', 'Jumlah pendaftar, diterima, cadangan, dan sisa kuota per jurusan dan jalur.', 'clipboard-check', 'emerald', 'ppdb.view'],
        'ppdb-list' => ['Daftar Pendaftar PPDB', 'Seluruh pendaftar lengkap dengan nilai, jalur, jurusan, dan status.', 'users', 'sky', 'ppdb.view'],
        'ppdb-accepted' => ['Daftar Peserta Didik Diterima', 'Pendaftar yang diterima/daftar ulang berurutan berdasarkan jurusan dan peringkat.', 'party-popper', 'teal', 'ppdb.view'],
        'payments' => ['Rekap Pembayaran', 'Penerimaan pembayaran per periode, jenis, dan metode.', 'wallet', 'amber', 'payments.view'],
        'receivables' => ['Tagihan Belum Dibayar', 'Daftar tagihan yang belum lunas beserta jatuh temponya.', 'triangle-alert', 'rose', 'payments.view'],
        'students' => ['Daftar Siswa', 'Data siswa per kelas, jurusan, dan status.', 'graduation-cap', 'indigo', 'students.view'],
        'class-recap' => ['Rekap Siswa per Kelas', 'Jumlah siswa laki-laki, perempuan, dan sisa kapasitas tiap kelas.', 'school', 'violet', 'classes.view'],
        'teachers' => ['Daftar Guru & Staf', 'Data pendidik dan tenaga kependidikan.', 'briefcase-business', 'orange', 'teachers.view'],
        'alumni' => ['Rekap Alumni', 'Alumni per angkatan beserta kegiatan setelah lulus.', 'award', 'pink', 'alumni.view'],
        'loans' => ['Laporan Peminjaman Buku', 'Transaksi peminjaman, keterlambatan, dan denda.', 'repeat', 'sky', 'library.view'],
        'books' => ['Inventaris Koleksi Buku', 'Seluruh koleksi dengan stok dan ketersediaan.', 'library', 'emerald', 'library.view'],
        'complaints' => ['Rekap Pengaduan', 'Pengaduan per kategori, status, dan waktu penyelesaian.', 'message-square-warning', 'rose', 'complaints.view'],
        'archives' => ['Daftar E-Arsip', 'Register surat dan dokumen yang diarsipkan.', 'archive', 'amber', 'archives.view'],
        'events' => ['Agenda Sekolah', 'Daftar agenda dan kegiatan pada suatu periode.', 'calendar-check', 'teal', 'reports.view'],
    ];

    private function allowed(): array
    {
        $u = auth()->user();

        return array_filter(self::REPORTS, fn ($r) => $u->can($r[4]));
    }

    public function index()
    {
        return view('reports.index', ['reports' => $this->allowed()]);
    }

    public function show(Request $request, string $report)
    {
        abort_unless(isset($this->allowed()[$report]), 404);
        $data = $this->{'build'.str_replace(' ', '', ucwords(str_replace('-', ' ', $report)))}($request);
        $data['key'] = $report;
        $format = $request->query('format');

        if (in_array($format, ['csv', 'pdf'], true)) {
            abort_unless($request->user()->can('reports.export'), 403);
            activity('export', "Mengekspor {$data['title']} ({$format})");
        }

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($data) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, array_column($data['columns'], 'label'), ';');
                foreach ($data['rows'] as $row) {
                    fputcsv($out, array_map(fn ($c) => $this->csvValue($c['type'] ?? 'text', $row[$c['key']] ?? ''), $data['columns']), ';');
                }
                if (! empty($data['totals'])) {
                    fputcsv($out, array_map(fn ($c) => isset($data['totals'][$c['key']]) ? $this->csvValue($c['type'] ?? 'text', $data['totals'][$c['key']]) : '', $data['columns']), ';');
                }
                fclose($out);
            }, "{$report}-".date('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        if ($format === 'pdf') {
            return Pdf::loadView('reports.pdf', $data)->setPaper('a4', count($data['columns']) > 6 ? 'landscape' : 'portrait')->download("{$report}-".date('Ymd-His').'.pdf');
        }

        return view('reports.show', $data + ['canExport' => $request->user()->can('reports.export')]);
    }

    private function csvValue(string $type, mixed $v): mixed
    {
        return match ($type) {
            'date' => $v ? tgl($v) : '',
            'num', 'money' => $v === '' || $v === null ? '' : (float) $v,
            default => $v,
        };
    }

    private function range(Request $r, bool $monthDefault = true): array
    {
        $from = $r->filled('from') ? $r->query('from') : ($monthDefault ? now()->startOfMonth()->toDateString() : now()->startOfYear()->toDateString());
        $to = $r->filled('to') ? $r->query('to') : now()->toDateString();

        return [$from, $to];
    }

    private function sub(?string ...$parts): string
    {
        return implode('  |  ', array_filter($parts));
    }

    private function dateFilters(): array
    {
        return [['name' => 'from', 'label' => 'Dari', 'type' => 'date'], ['name' => 'to', 'label' => 'Sampai', 'type' => 'date']];
    }

    private function yearFilter(): array
    {
        return ['name' => 'year', 'label' => 'Tahun Ajaran', 'options' => AcademicYear::orderByDesc('start_date')->pluck('name', 'id')->all()];
    }

    private function yearId(Request $r): ?int
    {
        return $r->filled('year') ? (int) $r->query('year') : AcademicYear::forPpdb()?->id;
    }

    // ============================================================ PPDB

    private function buildPpdbSummary(Request $r): array
    {
        $yid = $this->yearId($r);
        $year = AcademicYear::find($yid);
        $quotas = PpdbQuota::with(['major', 'track'])->where('academic_year_id', $yid)->get();
        $apps = Applicant::where('academic_year_id', $yid)->get()->groupBy(fn ($a) => $a->major_id.'-'.$a->track_id);
        $rows = collect();
        foreach (Major::orderBy('name')->get() as $m) {
            foreach (PpdbTrack::orderBy('sort_order')->get() as $t) {
                $k = $m->id.'-'.$t->id;
                $g = $apps[$k] ?? collect();
                $quota = (int) ($quotas->first(fn ($q) => $q->major_id == $m->id && $q->track_id == $t->id)->quota ?? 0);
                if ($quota === 0 && $g->isEmpty()) {
                    continue;
                }
                $seat = $g->whereIn('status', Applicant::SEAT_STATUSES)->count();
                $rows->push(['major' => $m->name, 'track' => $t->name, 'quota' => $quota, 'registered' => $g->where('status', '!=', 'draft')->count(), 'verified' => $g->whereIn('status', ['verified', 'accepted', 'waitlist', 'declined', 'enrolled'])->count(),
                    'accepted' => $seat, 'waitlist' => $g->where('status', 'waitlist')->count(), 'enrolled' => $g->where('status', 'enrolled')->count(), 'left' => max(0, $quota - $seat)]);
            }
        }

        return [
            'title' => 'Rekap PPDB per Jurusan & Jalur', 'subtitle' => $this->sub('TA '.($year?->name ?? '-')), 'filters' => [$this->yearFilter()],
            'columns' => [['key' => 'major', 'label' => 'Jurusan'], ['key' => 'track', 'label' => 'Jalur'], ['key' => 'quota', 'label' => 'Kuota', 'type' => 'num', 'align' => 'right'], ['key' => 'registered', 'label' => 'Pendaftar', 'type' => 'num', 'align' => 'right'],
                ['key' => 'verified', 'label' => 'Terverifikasi', 'type' => 'num', 'align' => 'right'], ['key' => 'accepted', 'label' => 'Diterima', 'type' => 'num', 'align' => 'right'], ['key' => 'waitlist', 'label' => 'Cadangan', 'type' => 'num', 'align' => 'right'],
                ['key' => 'enrolled', 'label' => 'Daftar Ulang', 'type' => 'num', 'align' => 'right'], ['key' => 'left', 'label' => 'Sisa Kuota', 'type' => 'num', 'align' => 'right']],
            'rows' => $rows->all(),
            'totals' => ['track' => 'TOTAL', 'quota' => $rows->sum('quota'), 'registered' => $rows->sum('registered'), 'verified' => $rows->sum('verified'), 'accepted' => $rows->sum('accepted'), 'waitlist' => $rows->sum('waitlist'), 'enrolled' => $rows->sum('enrolled'), 'left' => $rows->sum('left')],
        ];
    }

    private function buildPpdbList(Request $r): array
    {
        $yid = $this->yearId($r);
        $list = Applicant::with(['track', 'major', 'batch'])->where('academic_year_id', $yid)
            ->when($r->filled('status'), fn ($q) => $q->where('status', $r->query('status')))
            ->when($r->filled('track_id'), fn ($q) => $q->where('track_id', $r->query('track_id')))
            ->when($r->filled('major_id'), fn ($q) => $q->where('major_id', $r->query('major_id')))
            ->orderBy('registration_no')->get();

        return [
            'title' => 'Daftar Pendaftar PPDB', 'subtitle' => $this->sub('TA '.AcademicYear::find($yid)?->name, $r->filled('status') ? 'Status: '.(Applicant::STATUSES[$r->query('status')][0] ?? '') : null),
            'filters' => [$this->yearFilter(), ['name' => 'status', 'label' => 'Status', 'options' => labels(Applicant::STATUSES)], ['name' => 'track_id', 'label' => 'Jalur', 'options' => PpdbTrack::pluck('name', 'id')->all()], ['name' => 'major_id', 'label' => 'Jurusan', 'options' => Major::pluck('name', 'id')->all()]],
            'columns' => [['key' => 'no', 'label' => 'No. Daftar'], ['key' => 'name', 'label' => 'Nama'], ['key' => 'school', 'label' => 'Asal Sekolah'], ['key' => 'track', 'label' => 'Jalur'], ['key' => 'major', 'label' => 'Jurusan'],
                ['key' => 'rapor', 'label' => 'Rapor', 'type' => 'num', 'align' => 'right'], ['key' => 'final', 'label' => 'Nilai Akhir', 'type' => 'num', 'align' => 'right'], ['key' => 'status', 'label' => 'Status']],
            'rows' => $list->map(fn ($a) => ['no' => $a->registration_no ?: '(draft)', 'name' => $a->full_name, 'school' => $a->school_origin, 'track' => $a->track?->name, 'major' => $a->major?->name, 'rapor' => $a->avg_score, 'final' => $a->final_score, 'status' => $a->statusLabel()])->all(),
            'totals' => ['name' => 'JUMLAH: '.$list->count().' pendaftar'],
        ];
    }

    private function buildPpdbAccepted(Request $r): array
    {
        $yid = $this->yearId($r);
        $list = Applicant::with(['track', 'major'])->where('academic_year_id', $yid)->whereIn('status', Applicant::SEAT_STATUSES)
            ->when($r->filled('major_id'), fn ($q) => $q->where('major_id', $r->query('major_id')))->orderBy('major_id')->orderBy('rank')->orderByDesc('final_score')->get();

        return [
            'title' => 'Daftar Peserta Didik Diterima', 'subtitle' => $this->sub('TA '.AcademicYear::find($yid)?->name), 'filters' => [$this->yearFilter(), ['name' => 'major_id', 'label' => 'Jurusan', 'options' => Major::pluck('name', 'id')->all()]],
            'columns' => [['key' => 'n', 'label' => 'No', 'type' => 'num'], ['key' => 'no', 'label' => 'No. Daftar'], ['key' => 'name', 'label' => 'Nama'], ['key' => 'major', 'label' => 'Jurusan'], ['key' => 'track', 'label' => 'Jalur'],
                ['key' => 'final', 'label' => 'Nilai Akhir', 'type' => 'num', 'align' => 'right'], ['key' => 'status', 'label' => 'Status']],
            'rows' => $list->values()->map(fn ($a, $i) => ['n' => $i + 1, 'no' => $a->registration_no, 'name' => $a->full_name, 'major' => $a->major?->name, 'track' => $a->track?->name, 'final' => $a->final_score, 'status' => $a->statusLabel()])->all(),
            'totals' => ['name' => 'JUMLAH: '.$list->count().' peserta didik'],
        ];
    }

    // ============================================================ KEUANGAN

    private function buildPayments(Request $r): array
    {
        [$from, $to] = $this->range($r);
        $list = Payment::with(['type', 'applicant', 'student'])->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to)
            ->when($r->filled('status'), fn ($q) => $q->where('status', $r->query('status')), fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->when($r->filled('type'), fn ($q) => $q->where('payment_type_id', $r->query('type')))->orderBy('id')->get();
        $paid = $list->where('status', 'paid');

        return [
            'title' => 'Rekap Pembayaran', 'subtitle' => $this->sub('Periode '.tgl($from).' - '.tgl($to), $r->filled('status') ? 'Status: '.(Payment::STATUSES[$r->query('status')][0] ?? '') : null),
            'filters' => [...$this->dateFilters(), ['name' => 'status', 'label' => 'Status', 'options' => labels(Payment::STATUSES)], ['name' => 'type', 'label' => 'Jenis', 'options' => PaymentType::pluck('name', 'id')->all()]],
            'columns' => [['key' => 'date', 'label' => 'Tanggal', 'type' => 'date'], ['key' => 'invoice', 'label' => 'No. Tagihan'], ['key' => 'receipt', 'label' => 'No. Kuitansi'], ['key' => 'payer', 'label' => 'Pembayar'], ['key' => 'type', 'label' => 'Jenis'],
                ['key' => 'method', 'label' => 'Metode'], ['key' => 'amount', 'label' => 'Nominal', 'type' => 'money', 'align' => 'right'], ['key' => 'status', 'label' => 'Status']],
            'rows' => $list->map(fn ($p) => ['date' => ($p->paid_at ?? $p->created_at)->toDateString(), 'invoice' => $p->invoice_no, 'receipt' => $p->receipt_no, 'payer' => $p->payerName(), 'type' => $p->type?->name, 'method' => Payment::METHODS[$p->method] ?? '-', 'amount' => $p->amount, 'status' => $p->statusLabel()])->all(),
            'totals' => ['payer' => 'TOTAL LUNAS ('.$paid->count().' transaksi)', 'amount' => $paid->sum('amount')],
        ];
    }

    private function buildReceivables(Request $r): array
    {
        $list = Payment::with(['type', 'applicant', 'student'])->whereIn('status', ['unpaid', 'pending', 'rejected'])->orderBy('due_date')->orderBy('id')->get();

        return [
            'title' => 'Tagihan Belum Dibayar', 'subtitle' => $this->sub('Per '.tgl(now()), $list->count().' tagihan'), 'filters' => [],
            'columns' => [['key' => 'invoice', 'label' => 'No. Tagihan'], ['key' => 'payer', 'label' => 'Pembayar'], ['key' => 'type', 'label' => 'Jenis'], ['key' => 'due', 'label' => 'Jatuh Tempo', 'type' => 'date'], ['key' => 'late', 'label' => 'Telat (hari)', 'type' => 'num', 'align' => 'right'],
                ['key' => 'amount', 'label' => 'Nominal', 'type' => 'money', 'align' => 'right'], ['key' => 'status', 'label' => 'Status']],
            'rows' => $list->map(fn ($p) => ['invoice' => $p->invoice_no, 'payer' => $p->payerName(), 'type' => $p->type?->name, 'due' => $p->due_date?->toDateString(), 'late' => $p->due_date && $p->due_date->lt(today()) ? (int) $p->due_date->diffInDays(today()) : 0, 'amount' => $p->amount, 'status' => $p->statusLabel()])->all(),
            'totals' => ['payer' => 'TOTAL TAGIHAN', 'amount' => $list->sum('amount')],
        ];
    }

    // ============================================================ AKADEMIK

    private function buildStudents(Request $r): array
    {
        $list = Student::with(['classroom', 'major'])->when($r->filled('classroom_id'), fn ($q) => $q->where('classroom_id', $r->query('classroom_id')))
            ->when($r->filled('major_id'), fn ($q) => $q->where('major_id', $r->query('major_id')))
            ->when($r->filled('status'), fn ($q) => $q->where('status', $r->query('status')), fn ($q) => $q->where('status', 'active'))->orderBy('classroom_id')->orderBy('name')->get();

        return [
            'title' => 'Daftar Siswa', 'subtitle' => $this->sub(tgl(now()), $list->count().' siswa'),
            'filters' => [['name' => 'classroom_id', 'label' => 'Kelas', 'options' => Classroom::orderByDesc('academic_year_id')->orderBy('name')->pluck('name', 'id')->all()], ['name' => 'major_id', 'label' => 'Jurusan', 'options' => Major::pluck('name', 'id')->all()], ['name' => 'status', 'label' => 'Status', 'options' => labels(Student::STATUSES)]],
            'columns' => [['key' => 'n', 'label' => 'No', 'type' => 'num'], ['key' => 'nis', 'label' => 'NIS'], ['key' => 'nisn', 'label' => 'NISN'], ['key' => 'name', 'label' => 'Nama'], ['key' => 'gender', 'label' => 'L/P'], ['key' => 'class', 'label' => 'Kelas'], ['key' => 'major', 'label' => 'Jurusan'], ['key' => 'parent', 'label' => 'Orang Tua'], ['key' => 'status', 'label' => 'Status']],
            'rows' => $list->values()->map(fn ($s, $i) => ['n' => $i + 1, 'nis' => $s->nis, 'nisn' => $s->nisn, 'name' => $s->name, 'gender' => $s->gender, 'class' => $s->classroom?->name, 'major' => $s->major?->name, 'parent' => $s->father_name ?: $s->mother_name, 'status' => $s->statusLabel()])->all(),
            'totals' => ['name' => 'JUMLAH: '.$list->count().' siswa'],
        ];
    }

    private function buildClassRecap(Request $r): array
    {
        $yid = $this->yearId($r);
        $list = Classroom::with(['major', 'homeroom'])->withCount(['activeStudents', 'students as male_count' => fn ($q) => $q->where('status', 'active')->where('gender', 'L'), 'students as female_count' => fn ($q) => $q->where('status', 'active')->where('gender', 'P')])
            ->where('academic_year_id', $yid)->orderBy('grade')->orderBy('name')->get();

        return [
            'title' => 'Rekap Siswa per Kelas', 'subtitle' => $this->sub('TA '.AcademicYear::find($yid)?->name), 'filters' => [$this->yearFilter()],
            'columns' => [['key' => 'class', 'label' => 'Kelas'], ['key' => 'major', 'label' => 'Jurusan'], ['key' => 'homeroom', 'label' => 'Wali Kelas'], ['key' => 'male', 'label' => 'Laki-laki', 'type' => 'num', 'align' => 'right'], ['key' => 'female', 'label' => 'Perempuan', 'type' => 'num', 'align' => 'right'],
                ['key' => 'total', 'label' => 'Jumlah', 'type' => 'num', 'align' => 'right'], ['key' => 'capacity', 'label' => 'Kapasitas', 'type' => 'num', 'align' => 'right'], ['key' => 'free', 'label' => 'Sisa Kursi', 'type' => 'num', 'align' => 'right']],
            'rows' => $list->map(fn ($c) => ['class' => $c->name, 'major' => $c->major?->name ?? 'Umum', 'homeroom' => $c->homeroom?->name, 'male' => $c->male_count, 'female' => $c->female_count, 'total' => $c->active_students_count, 'capacity' => $c->capacity, 'free' => max(0, $c->capacity - $c->active_students_count)])->all(),
            'totals' => ['homeroom' => 'TOTAL', 'male' => $list->sum('male_count'), 'female' => $list->sum('female_count'), 'total' => $list->sum('active_students_count'), 'capacity' => $list->sum('capacity'), 'free' => $list->sum(fn ($c) => max(0, $c->capacity - $c->active_students_count))],
        ];
    }

    private function buildTeachers(Request $r): array
    {
        $list = Teacher::where('is_active', true)->when($r->filled('employment_status'), fn ($q) => $q->where('employment_status', $r->query('employment_status')))->orderBy('name')->get();

        return [
            'title' => 'Daftar Guru & Staf', 'subtitle' => $this->sub(tgl(now()), $list->count().' orang'), 'filters' => [['name' => 'employment_status', 'label' => 'Status Kepegawaian', 'options' => Teacher::STATUSES]],
            'columns' => [['key' => 'n', 'label' => 'No', 'type' => 'num'], ['key' => 'nip', 'label' => 'NIP'], ['key' => 'name', 'label' => 'Nama'], ['key' => 'gender', 'label' => 'L/P'], ['key' => 'position', 'label' => 'Jabatan'], ['key' => 'subject', 'label' => 'Mapel / Bidang'], ['key' => 'status', 'label' => 'Status'], ['key' => 'education', 'label' => 'Pendidikan'], ['key' => 'phone', 'label' => 'Kontak']],
            'rows' => $list->values()->map(fn ($t, $i) => ['n' => $i + 1, 'nip' => $t->nip, 'name' => $t->name, 'gender' => $t->gender, 'position' => $t->position, 'subject' => $t->subject, 'status' => $t->employment_status, 'education' => $t->education, 'phone' => $t->phone])->all(),
            'totals' => ['name' => 'JUMLAH: '.$list->count().' orang'],
        ];
    }

    private function buildAlumni(Request $r): array
    {
        $list = Alumnus::with('major')->when($r->filled('year'), fn ($q) => $q->where('graduation_year', $r->query('year')))
            ->when($r->filled('activity'), fn ($q) => $q->where('activity_type', $r->query('activity')))->orderByDesc('graduation_year')->orderBy('name')->get();

        return [
            'title' => 'Rekap Alumni', 'subtitle' => $this->sub($list->count().' alumni'),
            'filters' => [['name' => 'year', 'label' => 'Angkatan', 'options' => Alumnus::distinct()->orderByDesc('graduation_year')->pluck('graduation_year', 'graduation_year')->all()], ['name' => 'activity', 'label' => 'Kegiatan', 'options' => labels(Alumnus::ACTIVITIES)]],
            'columns' => [['key' => 'year', 'label' => 'Angkatan'], ['key' => 'name', 'label' => 'Nama'], ['key' => 'major', 'label' => 'Jurusan'], ['key' => 'activity', 'label' => 'Kegiatan'], ['key' => 'institution', 'label' => 'Kampus / Perusahaan'], ['key' => 'position', 'label' => 'Prodi / Jabatan'], ['key' => 'phone', 'label' => 'Kontak']],
            'rows' => $list->map(fn ($a) => ['year' => $a->graduation_year, 'name' => $a->name, 'major' => $a->major?->name, 'activity' => Alumnus::ACTIVITIES[$a->activity_type][0], 'institution' => $a->institution, 'position' => $a->position, 'phone' => $a->phone])->all(),
            'totals' => ['name' => 'JUMLAH: '.$list->count().' alumni'],
        ];
    }

    // ============================================================ LAYANAN

    private function buildLoans(Request $r): array
    {
        [$from, $to] = $this->range($r);
        $list = Loan::with(['book', 'student', 'teacher'])->whereDate('loan_date', '>=', $from)->whereDate('loan_date', '<=', $to)
            ->when($r->query('status') === 'overdue', fn ($q) => $q->where('status', 'borrowed')->whereDate('due_date', '<', today()), fn ($q) => $q->when($r->filled('status'), fn ($w) => $w->where('status', $r->query('status'))))
            ->orderBy('loan_date')->orderBy('id')->get();

        return [
            'title' => 'Laporan Peminjaman Buku', 'subtitle' => $this->sub('Periode '.tgl($from).' - '.tgl($to)),
            'filters' => [...$this->dateFilters(), ['name' => 'status', 'label' => 'Status', 'options' => ['borrowed' => 'Dipinjam', 'overdue' => 'Terlambat', 'returned' => 'Dikembalikan', 'lost' => 'Hilang']]],
            'columns' => [['key' => 'no', 'label' => 'No. Pinjam'], ['key' => 'date', 'label' => 'Tgl Pinjam', 'type' => 'date'], ['key' => 'book', 'label' => 'Buku'], ['key' => 'borrower', 'label' => 'Peminjam'], ['key' => 'due', 'label' => 'Jatuh Tempo', 'type' => 'date'], ['key' => 'back', 'label' => 'Kembali', 'type' => 'date'],
                ['key' => 'status', 'label' => 'Status'], ['key' => 'fine', 'label' => 'Denda', 'type' => 'money', 'align' => 'right']],
            'rows' => $list->map(fn ($l) => ['no' => $l->loan_no, 'date' => $l->loan_date->toDateString(), 'book' => $l->book?->title, 'borrower' => $l->borrowerName(), 'due' => $l->due_date->toDateString(), 'back' => $l->returned_at?->toDateString(), 'status' => $l->statusLabel(), 'fine' => $l->status === 'borrowed' ? $l->currentFine() : $l->fine])->all(),
            'totals' => ['borrower' => 'TOTAL '.$list->count().' transaksi', 'fine' => $list->sum(fn ($l) => $l->status === 'borrowed' ? $l->currentFine() : $l->fine)],
        ];
    }

    private function buildBooks(Request $r): array
    {
        $list = Book::with('category')->orderBy('title')->get();

        return [
            'title' => 'Inventaris Koleksi Buku', 'subtitle' => $this->sub(tgl(now()), $list->count().' judul'), 'filters' => [],
            'columns' => [['key' => 'n', 'label' => 'No', 'type' => 'num'], ['key' => 'isbn', 'label' => 'ISBN'], ['key' => 'title', 'label' => 'Judul'], ['key' => 'author', 'label' => 'Penulis'], ['key' => 'category', 'label' => 'Kategori'], ['key' => 'shelf', 'label' => 'Rak'], ['key' => 'stock', 'label' => 'Stok', 'type' => 'num', 'align' => 'right'], ['key' => 'available', 'label' => 'Tersedia', 'type' => 'num', 'align' => 'right']],
            'rows' => $list->values()->map(fn ($b, $i) => ['n' => $i + 1, 'isbn' => $b->isbn, 'title' => $b->title, 'author' => $b->author, 'category' => $b->category?->name, 'shelf' => $b->shelf, 'stock' => $b->stock, 'available' => $b->available])->all(),
            'totals' => ['author' => 'TOTAL', 'stock' => $list->sum('stock'), 'available' => $list->sum('available')],
        ];
    }

    private function buildComplaints(Request $r): array
    {
        [$from, $to] = $this->range($r, false);
        $list = Complaint::with('assignee')->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to)->when($r->filled('status'), fn ($q) => $q->where('status', $r->query('status')))->orderBy('id')->get();

        return [
            'title' => 'Rekap Pengaduan', 'subtitle' => $this->sub('Periode '.tgl($from).' - '.tgl($to)), 'filters' => [...$this->dateFilters(), ['name' => 'status', 'label' => 'Status', 'options' => labels(Complaint::STATUSES)]],
            'columns' => [['key' => 'ticket', 'label' => 'Tiket'], ['key' => 'date', 'label' => 'Tanggal', 'type' => 'date'], ['key' => 'name', 'label' => 'Pelapor'], ['key' => 'category', 'label' => 'Kategori'], ['key' => 'subject', 'label' => 'Perihal'], ['key' => 'status', 'label' => 'Status'], ['key' => 'days', 'label' => 'Hari Selesai', 'type' => 'num', 'align' => 'right'], ['key' => 'assignee', 'label' => 'Ditangani']],
            'rows' => $list->map(fn ($c) => ['ticket' => $c->ticket_no, 'date' => $c->created_at->toDateString(), 'name' => $c->name, 'category' => $c->category, 'subject' => $c->subject, 'status' => $c->statusLabel(), 'days' => $c->resolved_at ? (int) $c->created_at->diffInDays($c->resolved_at) : '', 'assignee' => $c->assignee?->name])->all(),
            'totals' => ['name' => 'TOTAL '.$list->count().' pengaduan'],
        ];
    }

    private function buildArchives(Request $r): array
    {
        [$from, $to] = $this->range($r, false);
        $list = Archive::with('category')->whereDate('date', '>=', $from)->whereDate('date', '<=', $to)->when($r->filled('kind'), fn ($q) => $q->where('kind', $r->query('kind')))->orderBy('date')->get();

        return [
            'title' => 'Daftar E-Arsip', 'subtitle' => $this->sub('Periode '.tgl($from).' - '.tgl($to)), 'filters' => [...$this->dateFilters(), ['name' => 'kind', 'label' => 'Jenis', 'options' => labels(Archive::KINDS)]],
            'columns' => [['key' => 'date', 'label' => 'Tanggal', 'type' => 'date'], ['key' => 'number', 'label' => 'Nomor'], ['key' => 'title', 'label' => 'Perihal'], ['key' => 'kind', 'label' => 'Jenis'], ['key' => 'category', 'label' => 'Kategori'], ['key' => 'party', 'label' => 'Asal / Tujuan'], ['key' => 'size', 'label' => 'Berkas']],
            'rows' => $list->map(fn ($a) => ['date' => $a->date?->toDateString(), 'number' => $a->number, 'title' => $a->title, 'kind' => $a->kindLabel(), 'category' => $a->category?->name, 'party' => $a->party, 'size' => $a->file ? strtoupper($a->file_ext).' · '.$a->sizeLabel() : '-'])->all(),
            'totals' => ['title' => 'TOTAL '.$list->count().' arsip'],
        ];
    }

    private function buildEvents(Request $r): array
    {
        [$from, $to] = $this->range($r, false);
        $to = $r->filled('to') ? $to : now()->endOfYear()->toDateString();
        $list = Event::whereDate('start_date', '>=', $from)->whereDate('start_date', '<=', $to)->when($r->filled('category'), fn ($q) => $q->where('category', $r->query('category')))->orderBy('start_date')->get();

        return [
            'title' => 'Agenda Sekolah', 'subtitle' => $this->sub('Periode '.tgl($from).' - '.tgl($to)), 'filters' => [...$this->dateFilters(), ['name' => 'category', 'label' => 'Kategori', 'options' => labels(Event::CATEGORIES)]],
            'columns' => [['key' => 'date', 'label' => 'Tanggal'], ['key' => 'title', 'label' => 'Agenda'], ['key' => 'category', 'label' => 'Kategori'], ['key' => 'time', 'label' => 'Waktu'], ['key' => 'location', 'label' => 'Lokasi'], ['key' => 'public', 'label' => 'Publik']],
            'rows' => $list->map(fn ($e) => ['date' => $e->dateRange(), 'title' => $e->title, 'category' => $e->categoryLabel(), 'time' => trim(($e->start_time ?? '').($e->end_time ? ' – '.$e->end_time : '')) ?: '-', 'location' => $e->location, 'public' => $e->is_public ? 'Ya' : 'Internal'])->all(),
            'totals' => ['title' => 'TOTAL '.$list->count().' agenda'],
        ];
    }
}
