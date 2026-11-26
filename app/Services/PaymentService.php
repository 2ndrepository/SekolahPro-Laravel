<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/** Logika pembayaran manual (tanpa payment gateway): tagihan -> bukti transfer -> verifikasi bendahara -> kuitansi. */
class PaymentService
{
    /** Buat tagihan biaya pendaftaran / daftar ulang bagi pendaftar. Mengembalikan null bila biayanya 0. */
    public function invoiceForApplicant(Applicant $a, string $kind): ?Payment
    {
        $type = PaymentType::ofKind($kind);
        $amount = (float) ($kind === 'registration' ? $a->batch?->registration_fee : $a->batch?->reregistration_fee);
        if (! $type || $amount <= 0) {
            return null;
        }

        return DB::transaction(function () use ($a, $type, $amount, $kind) {
            $existing = Payment::where('applicant_id', $a->id)->where('payment_type_id', $type->id)->where('status', '!=', 'cancelled')->lockForUpdate()->first();
            if ($existing) {
                return $existing;
            }

            return Payment::create([
                'invoice_no' => doc_number('INV', 'Ym'),
                'payment_type_id' => $type->id,
                'applicant_id' => $a->id,
                'description' => ($kind === 'registration' ? 'Biaya pendaftaran PPDB ' : 'Biaya daftar ulang ').($a->batch?->name ?? ''),
                'amount' => $amount,
                'status' => 'unpaid',
                'due_date' => $kind === 'registration' ? $a->batch?->end_date : $a->batch?->reregistration_end,
                'created_by' => auth()->id(),
            ]);
        });
    }

    /** Tagihan manual oleh bendahara untuk siswa atau pendaftar. */
    public function createManual(array $data, User $by): Payment
    {
        $type = PaymentType::findOrFail($data['payment_type_id']);
        $amount = (float) ($data['amount'] ?? $type->amount);
        if ($amount <= 0) {
            throw new \DomainException('Nominal tagihan harus lebih dari nol.');
        }

        return Payment::create([
            'invoice_no' => doc_number('INV', 'Ym'),
            'payment_type_id' => $type->id,
            'applicant_id' => $data['applicant_id'] ?? null,
            'student_id' => $data['student_id'] ?? null,
            'description' => $data['description'] ?: $type->name,
            'amount' => $amount,
            'status' => 'unpaid',
            'due_date' => $data['due_date'] ?? null,
            'created_by' => $by->id,
        ]);
    }

    /** Pembayar mengunggah bukti transfer. */
    public function submitProof(Payment $payment, UploadedFile $proof, array $data): Payment
    {
        return DB::transaction(function () use ($payment, $proof, $data) {
            $p = Payment::lockForUpdate()->findOrFail($payment->id);
            if (! in_array($p->status, ['unpaid', 'rejected'], true)) {
                throw new \DomainException('Tagihan ini tidak dapat diunggah bukti bayarnya (status: '.$p->statusLabel().').');
            }
            if ($p->proof) {
                delete_private($p->proof);
            }
            [$path] = store_private($proof, 'payments');
            $p->update([
                'proof' => $path, 'status' => 'pending', 'method' => $data['method'] ?? 'transfer',
                'bank_account_id' => $data['bank_account_id'] ?? null, 'sender_name' => $data['sender_name'] ?? null,
                'paid_at' => $data['paid_at'] ?? now(), 'note' => null,
            ]);
            notify_roles(['bendahara'], 'Bukti bayar baru', "{$p->invoice_no} · {$p->payerName()} · ".rupiah($p->amount), route('payments.show', $p->id), 'wallet', 'amber');

            return $p;
        });
    }

    public function verify(Payment $payment, User $by): Payment
    {
        return DB::transaction(function () use ($payment, $by) {
            $p = Payment::lockForUpdate()->findOrFail($payment->id);
            if ($p->status === 'paid') {
                throw new \DomainException('Pembayaran ini sudah lunas.');
            }
            if (! in_array($p->status, ['pending', 'unpaid'], true)) {
                throw new \DomainException('Hanya pembayaran berstatus menunggu verifikasi / belum dibayar yang dapat disahkan.');
            }
            $p->update([
                'status' => 'paid', 'verified_by' => $by->id, 'verified_at' => now(),
                'paid_at' => $p->paid_at ?? now(), 'receipt_no' => doc_number('KWT', 'Ym'), 'note' => null,
                'method' => $p->method ?? 'tunai',
            ]);
            activity('payment', "Memverifikasi pembayaran {$p->invoice_no} ".rupiah($p->amount), $p);
            if ($p->applicant?->user_id) {
                notify($p->applicant->user_id, 'Pembayaran diterima ✔', "{$p->invoice_no} sebesar ".rupiah($p->amount).' telah diverifikasi. Kuitansi tersedia.', route('portal.payments'), 'wallet', 'emerald');
            }

            return $p;
        });
    }

    public function reject(Payment $payment, string $reason, User $by): Payment
    {
        return DB::transaction(function () use ($payment, $reason, $by) {
            $p = Payment::lockForUpdate()->findOrFail($payment->id);
            if ($p->status !== 'pending') {
                throw new \DomainException('Hanya pembayaran berstatus menunggu verifikasi yang dapat ditolak.');
            }
            $p->update(['status' => 'rejected', 'verified_by' => $by->id, 'verified_at' => now(), 'note' => $reason]);
            activity('payment', "Menolak bukti bayar {$p->invoice_no}", $p);
            if ($p->applicant?->user_id) {
                notify($p->applicant->user_id, 'Bukti bayar ditolak', $reason, route('portal.payments'), 'wallet', 'rose');
            }

            return $p;
        });
    }

    public function cancel(Payment $payment): Payment
    {
        return DB::transaction(function () use ($payment) {
            $p = Payment::lockForUpdate()->findOrFail($payment->id);
            if ($p->status === 'paid') {
                throw new \DomainException('Pembayaran yang sudah lunas tidak dapat dibatalkan.');
            }
            $p->update(['status' => 'cancelled']);

            return $p;
        });
    }

    /** Catat pembayaran tunai langsung lunas oleh bendahara. */
    public function recordCash(Payment $payment, User $by, ?string $sender = null): Payment
    {
        return DB::transaction(function () use ($payment, $by, $sender) {
            $p = Payment::lockForUpdate()->findOrFail($payment->id);
            if (! in_array($p->status, ['unpaid', 'rejected', 'pending'], true)) {
                throw new \DomainException('Tagihan ini tidak dapat dicatat pembayarannya.');
            }
            $p->update([
                'status' => 'paid', 'method' => 'tunai', 'sender_name' => $sender ?: $p->payerName(),
                'paid_at' => now(), 'verified_by' => $by->id, 'verified_at' => now(), 'receipt_no' => doc_number('KWT', 'Ym'),
            ]);
            activity('payment', "Mencatat pembayaran tunai {$p->invoice_no} ".rupiah($p->amount), $p);
            if ($p->applicant?->user_id) {
                notify($p->applicant->user_id, 'Pembayaran tunai dicatat ✔', "{$p->invoice_no} telah lunas.", route('portal.payments'), 'wallet', 'emerald');
            }

            return $p;
        });
    }

    public function isApplicantPaid(Applicant $a, string $kind): bool
    {
        $type = PaymentType::ofKind($kind);
        $amount = (float) ($kind === 'registration' ? $a->batch?->registration_fee : $a->batch?->reregistration_fee);
        if (! $type || $amount <= 0) {
            return true;
        }

        return Payment::where('applicant_id', $a->id)->where('payment_type_id', $type->id)->where('status', 'paid')->exists();
    }

    public function studentBill(Student $s, PaymentType $type, ?string $desc, ?string $due): Payment
    {
        return $this->createManual(['payment_type_id' => $type->id, 'student_id' => $s->id, 'description' => $desc, 'due_date' => $due], auth()->user());
    }
}
