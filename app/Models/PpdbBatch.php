<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpdbBatch extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'gelombang PPDB';

    protected function casts(): array
    {
        return [
            'start_date' => 'date', 'end_date' => 'date', 'announcement_date' => 'date',
            'reregistration_start' => 'date', 'reregistration_end' => 'date',
            'registration_fee' => 'decimal:2', 'reregistration_fee' => 'decimal:2',
            'is_active' => 'boolean', 'is_announced' => 'boolean', 'announced_at' => 'datetime',
        ];
    }

    public function year(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class, 'batch_id');
    }

    /** Pendaftaran terbuka: aktif, dalam rentang tanggal, dan saklar PPDB menyala. */
    public function isOpen(): bool
    {
        return $this->is_active
            && setting('ppdb_open', '1') === '1'
            && today()->betweenIncluded($this->start_date, $this->end_date);
    }

    public static function openBatch(): ?self
    {
        return static::query()->where('is_active', true)->orderBy('start_date')->get()->first(fn (self $b) => $b->isOpen());
    }

    public function phase(): string
    {
        if (! $this->is_active) {
            return 'Nonaktif';
        }
        if (today()->lt($this->start_date)) {
            return 'Belum dibuka';
        }
        if (today()->gt($this->end_date)) {
            return 'Ditutup';
        }

        return setting('ppdb_open', '1') === '1' ? 'Dibuka' : 'Dijeda';
    }

    public function phaseTone(): string
    {
        return match ($this->phase()) {
            'Dibuka' => 'emerald', 'Belum dibuka' => 'sky', 'Dijeda' => 'amber', default => 'slate',
        };
    }
}
