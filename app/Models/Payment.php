<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use LogsActivity;

    public const STATUSES = [
        'unpaid' => ['Belum Dibayar', 'amber'],
        'pending' => ['Menunggu Verifikasi', 'sky'],
        'paid' => ['Lunas', 'emerald'],
        'rejected' => ['Ditolak', 'rose'],
        'cancelled' => ['Dibatalkan', 'slate'],
    ];

    public const METHODS = ['transfer' => 'Transfer Bank', 'tunai' => 'Tunai di Sekolah', 'qris' => 'QRIS / E-Wallet (manual)'];

    protected $guarded = [];

    protected string $logLabelText = 'pembayaran';

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'due_date' => 'date', 'paid_at' => 'datetime', 'verified_at' => 'datetime'];
    }

    public function logName(): string
    {
        return $this->invoice_no;
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(PaymentType::class, 'payment_type_id');
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusTone(): string
    {
        return self::STATUSES[$this->status][1] ?? 'slate';
    }

    public function payerName(): string
    {
        return $this->applicant?->full_name ?? $this->student?->name ?? '-';
    }

    public function payerRef(): string
    {
        return $this->applicant ? 'Pendaftar '.$this->applicant->registration_no : ($this->student ? 'Siswa NIS '.$this->student->nis : '');
    }
}
