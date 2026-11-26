<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpdbTrack extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'jalur PPDB';

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function quotas(): HasMany
    {
        return $this->hasMany(PpdbQuota::class, 'track_id');
    }

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class, 'track_id');
    }
}
