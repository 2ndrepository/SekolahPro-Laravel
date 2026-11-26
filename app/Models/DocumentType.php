<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentType extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'syarat dokumen';

    protected function casts(): array
    {
        return ['is_required' => 'boolean', 'is_active' => 'boolean'];
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(PpdbTrack::class, 'track_id');
    }

    /** Jenis dokumen yang berlaku untuk suatu jalur (null = semua jalur). */
    public function scopeForTrack($query, ?int $trackId)
    {
        return $query->where('is_active', true)->where(fn ($w) => $w->whereNull('track_id')->orWhere('track_id', $trackId));
    }
}
