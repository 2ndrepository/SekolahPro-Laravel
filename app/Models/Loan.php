<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use LogsActivity;

    public const STATUSES = [
        'borrowed' => ['Dipinjam', 'sky'],
        'overdue' => ['Terlambat', 'rose'],
        'returned' => ['Dikembalikan', 'emerald'],
        'lost' => ['Hilang', 'slate'],
    ];

    protected $guarded = [];

    protected string $logLabelText = 'peminjaman';

    protected function casts(): array
    {
        return ['loan_date' => 'date', 'due_date' => 'date', 'returned_at' => 'date', 'fine' => 'decimal:2', 'fine_paid' => 'boolean'];
    }

    public function logName(): string
    {
        return $this->loan_no;
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function borrowerName(): string
    {
        return $this->borrower_type === 'teacher' ? ($this->teacher?->name ?? '-') : ($this->student?->name ?? '-');
    }

    public function isActive(): bool
    {
        return $this->status === 'borrowed';
    }

    public function isOverdue(): bool
    {
        return $this->status === 'borrowed' && $this->due_date->lt(today());
    }

    /** Status tampilan: pinjaman aktif yang lewat jatuh tempo ditampilkan "Terlambat". */
    public function displayStatus(): string
    {
        return $this->isOverdue() ? 'overdue' : $this->status;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->displayStatus()][0] ?? $this->status;
    }

    public function statusTone(): string
    {
        return self::STATUSES[$this->displayStatus()][1] ?? 'slate';
    }

    public function lateDays(): int
    {
        $end = $this->returned_at ?? today();

        return max(0, (int) $this->due_date->diffInDays($end, false));
    }

    public function currentFine(): float
    {
        return $this->lateDays() * (float) setting('library_fine_per_day', 1000);
    }
}
