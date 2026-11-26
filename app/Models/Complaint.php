<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    use LogsActivity;

    public const STATUSES = [
        'new' => ['Baru', 'sky'],
        'processing' => ['Diproses', 'amber'],
        'resolved' => ['Selesai', 'emerald'],
        'rejected' => ['Ditolak', 'rose'],
    ];

    public const PRIORITIES = ['low' => ['Rendah', 'slate'], 'normal' => ['Normal', 'sky'], 'high' => ['Tinggi', 'rose']];

    public const CATEGORIES = ['Layanan', 'Akademik', 'Sarana & Prasarana', 'PPDB', 'Keuangan', 'Perundungan / Keamanan', 'Saran & Aspirasi', 'Lainnya'];

    protected $guarded = [];

    protected string $logLabelText = 'pengaduan';

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function logName(): string
    {
        return $this->ticket_no;
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ComplaintReply::class)->oldest();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusTone(): string
    {
        return self::STATUSES[$this->status][1] ?? 'slate';
    }
}
