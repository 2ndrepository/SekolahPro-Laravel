<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\BankAccount;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\Student;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $service) {}

    private function query(Request $r)
    {
        $q = trim((string) $r->query('q'));

        return Payment::query()->with(['type', 'applicant', 'student'])
            ->when($q !== '', fn ($w) => $w->where(function ($x) use ($q) {
                $x->where('invoice_no', 'like', "%{$q}%")->orWhere('receipt_no', 'like', "%{$q}%")->orWhere('sender_name', 'like', "%{$q}%")
                    ->orWhereHas('applicant', fn ($a) => $a->where('full_name', 'like', "%{$q}%")->orWhere('registration_no', 'like', "%{$q}%"))
                    ->orWhereHas('student', fn ($s) => $s->where('name', 'like', "%{$q}%")->orWhere('nis', 'like', "%{$q}%"));
            }))
            ->when($r->filled('status'), fn ($w) => $w->where('status', $r->query('status')))
            ->when($r->filled('type'), fn ($w) => $w->where('payment_type_id', $r->query('type')))
            ->when($r->query('payer') === 'applicant', fn ($w) => $w->whereNotNull('applicant_id')->whereNull('student_id'))
            ->when($r->query('payer') === 'student', fn ($w) => $w->whereNotNull('student_id'))
            ->when($r->filled('from'), fn ($w) => $w->whereDate('created_at', '>=', $r->query('from')))
            ->when($r->filled('to'), fn ($w) => $w->whereDate('created_at', '<=', $r->query('to')));
    }

    public function index(Request $request)
    {
        $items = $this->query($request)->latest('id')->paginate((int) setting('per_page', 15))->withQueryString();
        $monthStart = now()->startOfMonth();
        $stats = [
            'received_month' => (float) Payment::where('status', 'paid')->where('paid_at', '>=', $monthStart)->sum('amount'),
            'received_total' => (float) Payment::where('status', 'paid')->sum('amount'),
            'pending' => Payment::where('status', 'pending')->count(),
            'unpaid' => (float) Payment::where('status', 'unpaid')->sum('amount'),
            'unpaid_count' => Payment::where('status', 'unpaid')->count(),
        ];

        return view('payments.index', [
            'items' => $items, 'stats' => $stats, 'types' => PaymentType::orderBy('name')->get(),
            'applicants' => Applicant::whereNotNull('registration_no')->whereNotIn('status', ['withdrawn'])->orderBy('full_name')->limit(600)->get(['id', 'full_name', 'registration_no']),
            'students' => Student::where('status', 'active')->orderBy('name')->limit(1500)->get(['id', 'name', 'nis']),
            'canManage' => $request->user()->can('payments.manage'),
        ]);
    }

    public function show(int $id)
    {
        $p = Payment::with(['type', 'applicant.batch', 'student.classroom', 'bank', 'verifier', 'creator'])->findOrFail($id);

        return view('payments.show', [
            'p' => $p, 'banks' => BankAccount::where('is_active', true)->get(),
            'canVerify' => auth()->user()->can('payments.verify'), 'canManage' => auth()->user()->can('payments.manage'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'payer' => ['required', 'in:applicant,student'],
            'applicant_id' => ['required_if:payer,applicant', 'nullable', 'exists:applicants,id'],
            'student_id' => ['required_if:payer,student', 'nullable', 'exists:students,id'],
            'payment_type_id' => ['required', 'exists:payment_types,id'],
            'amount' => ['nullable', 'numeric', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
            'due_date' => ['nullable', 'date'],
        ], [], ['applicant_id' => 'pendaftar', 'student_id' => 'siswa', 'payment_type_id' => 'jenis pembayaran']);
        if ($data['payer'] === 'applicant') {
            $data['student_id'] = null;
        } else {
            $data['applicant_id'] = null;
        }
        $p = $this->service->createManual($data, $request->user());

        return redirect()->route('payments.show', $p->id)->with('success', "Tagihan {$p->invoice_no} berhasil dibuat.");
    }

    public function verify(Request $request, int $id)
    {
        $p = $this->service->verify(Payment::findOrFail($id), $request->user());

        return back()->with('success', "Pembayaran {$p->invoice_no} disahkan. No. kuitansi {$p->receipt_no}.");
    }

    public function reject(Request $request, int $id)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:300']], [], ['reason' => 'alasan penolakan']);
        $this->service->reject(Payment::findOrFail($id), $data['reason'], $request->user());

        return back()->with('success', 'Bukti bayar ditolak dan pembayar diberi tahu.');
    }

    public function cash(Request $request, int $id)
    {
        $data = $request->validate(['sender_name' => ['nullable', 'string', 'max:120']]);
        $p = $this->service->recordCash(Payment::findOrFail($id), $request->user(), $data['sender_name'] ?? null);

        return back()->with('success', "Pembayaran tunai dicatat. No. kuitansi {$p->receipt_no}.");
    }

    public function cancel(int $id)
    {
        $this->service->cancel(Payment::findOrFail($id));

        return back()->with('success', 'Tagihan dibatalkan.');
    }

    public function proof(int $id)
    {
        $p = Payment::findOrFail($id);
        $path = private_path($p->proof);
        abort_unless($path, 404);

        return response()->file($path);
    }

    public function receipt(int $id)
    {
        $p = Payment::with(['type', 'applicant', 'student', 'bank', 'verifier'])->findOrFail($id);
        abort_unless($p->status === 'paid', 404, 'Kuitansi hanya tersedia untuk pembayaran lunas.');

        return view('payments.receipt', ['p' => $p]);
    }
}
