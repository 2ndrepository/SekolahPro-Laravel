<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbQuota extends Model
{
    protected $guarded = [];

    public function year(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(PpdbTrack::class, 'track_id');
    }

    /** Jumlah pendaftar yang sudah menempati kuota ini (diterima + sudah daftar ulang). */
    public function taken(): int
    {
        return Applicant::query()
            ->where('academic_year_id', $this->academic_year_id)
            ->where('major_id', $this->major_id)
            ->where('track_id', $this->track_id)
            ->whereIn('status', Applicant::SEAT_STATUSES)
            ->count();
    }
}
