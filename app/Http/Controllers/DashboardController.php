<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Applicant;
use App\Models\Archive;
use App\Models\Book;
use App\Models\Complaint;
use App\Models\Event;
use App\Models\Loan;
use App\Models\Major;
use App\Models\Payment;
use App\Models\Post;
use App\Models\PpdbBatch;
use App\Models\PpdbQuota;
use App\Models\PpdbTrack;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();
        abort_if($u->isApplicant(), 403);
        $year = AcademicYear::forPpdb();
        $d = ['user' => $u, 'year' => $year];
        $tpl = fn ($n) => number_format($n, 0, ',', '.');

        // ---- ringkasan kartu per kewenangan
        $cards = [];
        if ($u->can('ppdb.view')) {
            $q = Applicant::query()->when($year, fn ($w) => $w->where('academic_year_id', $year->id));
            $cards[] = ['Total Pendaftar', $tpl((clone $q)->where('status', '!=', 'draft')->count()), 'users', 'emerald', 'TA '.($year?->name ?? '-').' · '.(clone $q)->where('status', 'draft')->count().' draft', route('applicants.index')];
            $cards[] = ['Menunggu Verifikasi', $tpl((clone $q)->where('status', 'submitted')->count()), 'clock', 'sky', 'perlu diperiksa panitia', route('applicants.index', ['status' => 'submitted'])];
            $cards[] = ['Diterima', $tpl((clone $q)->whereIn('status', Applicant::SEAT_STATUSES)->count()), 'party-popper', 'teal', (clone $q)->where('status', 'enrolled')->count().' sudah daftar ulang', route('applicants.index', ['status' => 'accepted'])];
        }
        if ($u->can('payments.view')) {
            $cards[] = ['Pemasukan Bulan Ini', rupiah(Payment::where('status', 'paid')->where('paid_at', '>=', now()->startOfMonth())->sum('amount')), 'wallet', 'amber', Payment::where('status', 'pending')->count().' bukti menunggu verifikasi', route('payments.index')];
        }
        if ($u->can('students.view')) {
            $cards[] = ['Siswa Aktif', $tpl(Student::where('status', 'active')->count()), 'graduation-cap', 'indigo', $tpl(Teacher::where('is_active', true)->count()).' guru & staf', route('students.index')];
        }
        if ($u->can('library.view')) {
            $cards[] = ['Peminjaman Aktif', $tpl(Loan::where('status', 'borrowed')->count()), 'repeat', 'violet', Loan::where('status', 'borrowed')->whereDate('due_date', '<', today())->count().' terlambat', route('loans.index')];
        }
        if ($u->can('complaints.view')) {
            $cards[] = ['Pengaduan Baru', $tpl(Complaint::where('status', 'new')->count()), 'message-square-warning', 'rose', Complaint::where('status', 'processing')->count().' sedang diproses', route('complaints.index', ['status' => 'new'])];
        }
        if ($u->can('posts.manage')) {
            $cards[] = ['Berita Terbit', $tpl(Post::published()->count()), 'newspaper', 'pink', Post::where('status', 'draft')->count().' draft', route('posts.index')];
        }
        if ($u->can('archives.view')) {
            $cards[] = ['Arsip Digital', $tpl(Archive::count()), 'archive', 'orange', file_size_label((int) Archive::sum('file_size')), route('archives.index')];
        }
        $d['cards'] = array_slice($cards, 0, 8);

        // ---- grafik pendaftar per hari (30 hari)
        if ($u->can('ppdb.view')) {
            $days = collect(range(29, 0))->map(fn ($i) => now()->subDays($i)->toDateString());
            $perDay = Applicant::query()->whereNotNull('submitted_at')->when($year, fn ($w) => $w->where('academic_year_id', $year->id))
                ->where('submitted_at', '>=', now()->subDays(29)->startOfDay())->selectRaw('DATE(submitted_at) d, count(*) c')->groupBy('d')->pluck('c', 'd');
            $d['chartDaily'] = ['type' => 'line', 'labels' => $days->map(fn ($x) => tgl($x, 'd M'))->all(), 'datasets' => [['label' => 'Pendaftar', 'data' => $days->map(fn ($x) => (int) ($perDay[$x] ?? 0))->all(), 'color' => '#10b981']]];

            $byMajor = Applicant::where('applicants.status', '!=', 'draft')->when($year, fn ($w) => $w->where('academic_year_id', $year->id))
                ->join('majors', 'majors.id', '=', 'applicants.major_id')->selectRaw('majors.name n, count(*) c')->groupBy('majors.name')->orderByDesc('c')->get();
            $d['chartMajor'] = ['type' => 'doughnut', 'labels' => $byMajor->pluck('n')->all(), 'datasets' => [['data' => $byMajor->pluck('c')->map(fn ($x) => (int) $x)->all()]]];

            // kuota vs terisi
            if ($year) {
                $quota = PpdbQuota::where('academic_year_id', $year->id)->selectRaw('major_id, sum(quota) q')->groupBy('major_id')->pluck('q', 'major_id');
                $taken = Applicant::where('academic_year_id', $year->id)->whereIn('status', Applicant::SEAT_STATUSES)->selectRaw('major_id, count(*) c')->groupBy('major_id')->pluck('c', 'major_id');
                $majors = Major::whereIn('id', $quota->keys())->orderBy('name')->get();
                $d['chartQuota'] = ['type' => 'bar', 'labels' => $majors->pluck('code')->all(), 'datasets' => [
                    ['label' => 'Kuota', 'data' => $majors->map(fn ($m) => (int) ($quota[$m->id] ?? 0))->all(), 'color' => '#cbd5e1'],
                    ['label' => 'Terisi', 'data' => $majors->map(fn ($m) => (int) ($taken[$m->id] ?? 0))->all(), 'color' => '#10b981'],
                ]];
            }
            $statusCounts = Applicant::query()->when($year, fn ($w) => $w->where('academic_year_id', $year->id))->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');
            $d['funnel'] = collect(Applicant::STATUSES)->map(fn ($s, $k) => ['label' => $s[0], 'tone' => $s[1], 'count' => (int) ($statusCounts[$k] ?? 0)])->filter(fn ($x) => $x['count'] > 0)->values();
            $d['recentApplicants'] = Applicant::with(['track', 'major'])->where('status', '!=', 'draft')->latest('submitted_at')->limit(6)->get();
            $d['openBatch'] = PpdbBatch::openBatch();
        }

        // ---- grafik keuangan 6 bulan
        if ($u->can('payments.view')) {
            $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());
            $sum = Payment::where('status', 'paid')->where('paid_at', '>=', $months->first())->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') m, sum(amount) s")->groupBy('m')->pluck('s', 'm');
            $d['chartMoney'] = ['type' => 'bar', 'money' => true, 'labels' => $months->map(fn ($m) => tgl($m, 'M Y'))->all(), 'datasets' => [['label' => 'Pemasukan', 'data' => $months->map(fn ($m) => (float) ($sum[$m->format('Y-m')] ?? 0))->all(), 'color' => '#f59e0b']]];
            $d['pendingPayments'] = Payment::with(['type', 'applicant', 'student'])->where('status', 'pending')->latest('id')->limit(5)->get();
        }

        if ($u->can('students.view')) {
            $byGrade = Student::where('students.status', 'active')->join('classrooms', 'classrooms.id', '=', 'students.classroom_id')->selectRaw('classrooms.grade g, count(*) c')->groupBy('classrooms.grade')->orderBy('g')->get();
            $d['chartGrade'] = ['type' => 'bar', 'labels' => $byGrade->map(fn ($r) => 'Kelas '.[10 => 'X', 11 => 'XI', 12 => 'XII'][$r->g] ?? $r->g)->all(), 'datasets' => [['label' => 'Siswa', 'data' => $byGrade->pluck('c')->map(fn ($x) => (int) $x)->all(), 'color' => '#6366f1']]];
        }
        if ($u->can('library.view')) {
            $d['overdueLoans'] = Loan::with(['book', 'student', 'teacher'])->where('status', 'borrowed')->whereDate('due_date', '<', today())->orderBy('due_date')->limit(5)->get();
        }
        $d['upcomingEvents'] = Event::whereDate('start_date', '>=', today())->orderBy('start_date')->limit(5)->get();
        $d['recentLatest'] = ($u->can('posts.manage')) ? Post::latest('id')->limit(4)->get() : collect();
        $d['hour'] = (int) now()->format('H');

        return view('dashboard', $d);
    }
}
