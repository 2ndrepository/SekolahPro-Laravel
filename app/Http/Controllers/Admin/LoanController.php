<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\LibraryService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function __construct(private LibraryService $library) {}

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');
        $items = Loan::with(['book', 'student', 'teacher'])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('loan_no', 'like', "%{$q}%")
                ->orWhereHas('book', fn ($b) => $b->where('title', 'like', "%{$q}%"))
                ->orWhereHas('student', fn ($s) => $s->where('name', 'like', "%{$q}%")->orWhere('nis', 'like', "%{$q}%"))
                ->orWhereHas('teacher', fn ($t) => $t->where('name', 'like', "%{$q}%"))))
            ->when($status === 'overdue', fn ($w) => $w->where('status', 'borrowed')->whereDate('due_date', '<', today()))
            ->when($status === 'borrowed', fn ($w) => $w->where('status', 'borrowed')->whereDate('due_date', '>=', today()))
            ->when(in_array($status, ['returned', 'lost'], true), fn ($w) => $w->where('status', $status))
            ->when($request->query('fine') === '1', fn ($w) => $w->where('fine', '>', 0)->where('fine_paid', false))
            ->latest('id')->paginate((int) setting('per_page', 15))->withQueryString();

        return view('loans.index', [
            'items' => $items, 'q' => $q, 'status' => $status,
            'stats' => [
                'active' => Loan::where('status', 'borrowed')->count(),
                'overdue' => Loan::where('status', 'borrowed')->whereDate('due_date', '<', today())->count(),
                'month' => Loan::whereYear('loan_date', now()->year)->whereMonth('loan_date', now()->month)->count(),
                'fines' => (float) Loan::where('fine', '>', 0)->where('fine_paid', false)->sum('fine'),
            ],
            'books' => Book::where('is_active', true)->where('available', '>', 0)->orderBy('title')->get(['id', 'title', 'author', 'available']),
            'students' => Student::where('status', 'active')->orderBy('name')->limit(2000)->get(['id', 'name', 'nis']),
            'teachers' => Teacher::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'canManage' => $request->user()->can('library.manage'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'borrower_type' => ['required', 'in:student,teacher'],
            'student_id' => ['required_if:borrower_type,student', 'nullable', 'exists:students,id'],
            'teacher_id' => ['required_if:borrower_type,teacher', 'nullable', 'exists:teachers,id'],
            'book_id' => ['required', 'exists:books,id'],
            'loan_date' => ['nullable', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:250'],
        ], [], ['student_id' => 'siswa', 'teacher_id' => 'guru', 'book_id' => 'buku']);
        $borrower = $data['borrower_type'] === 'teacher' ? $data['teacher_id'] : $data['student_id'];
        $loan = $this->library->borrow((int) $data['book_id'], $data['borrower_type'], (int) $borrower, $data['loan_date'] ?? null, $data['notes'] ?? null);

        return back()->with('success', "Peminjaman {$loan->loan_no} dicatat. Jatuh tempo ".tgl($loan->due_date, 'd F Y').'.');
    }

    public function giveBack(int $id)
    {
        $l = $this->library->return(Loan::findOrFail($id));

        return back()->with('success', $l->fine > 0 ? 'Buku dikembalikan. Denda keterlambatan '.rupiah($l->fine).'.' : 'Buku berhasil dikembalikan.');
    }

    public function lost(int $id)
    {
        $this->library->return(Loan::findOrFail($id), true);

        return back()->with('success', 'Peminjaman ditandai buku hilang; stok buku disesuaikan.');
    }

    public function renew(int $id)
    {
        $l = $this->library->renew(Loan::findOrFail($id));

        return back()->with('success', 'Peminjaman diperpanjang sampai '.tgl($l->due_date, 'd F Y').'.');
    }

    public function payFine(int $id)
    {
        $l = Loan::findOrFail($id);
        abort_unless($l->fine > 0 && ! $l->fine_paid, 422, 'Tidak ada denda yang perlu dibayar.');
        $l->update(['fine_paid' => true]);

        return back()->with('success', 'Denda '.rupiah($l->fine).' ditandai sudah dibayar.');
    }

    public function destroy(int $id)
    {
        $l = Loan::findOrFail($id);
        if ($l->status === 'borrowed') {
            throw new \DomainException('Pinjaman yang masih aktif tidak dapat dihapus. Kembalikan bukunya terlebih dahulu.');
        }
        $l->delete();

        return back()->with('success', 'Riwayat peminjaman dihapus.');
    }
}
