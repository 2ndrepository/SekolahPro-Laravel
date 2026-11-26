<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use LogsActivity;

    public const STATUSES = [
        'active' => ['Aktif', 'emerald'],
        'graduated' => ['Lulus', 'indigo'],
        'transferred' => ['Pindah', 'amber'],
        'dropped' => ['Keluar', 'rose'],
        'leave' => ['Cuti', 'slate'],
    ];

    public const RELIGIONS = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

    protected $guarded = [];

    protected string $logLabelText = 'siswa';

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function photoUrl(): ?string
    {
        return upload_url($this->photo);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusTone(): string
    {
        return self::STATUSES[$this->status][1] ?? 'slate';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return mb_strtoupper(mb_substr($parts[0] ?? '?', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
    }
}
