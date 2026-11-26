<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Committee extends Model
{
    use LogsActivity;

    public const POSITIONS = ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Koordinator Verifikasi', 'Verifikator', 'Seksi Humas', 'Seksi Teknis', 'Anggota'];

    protected $guarded = [];

    protected string $logLabelText = 'kepanitiaan PPDB';

    protected function casts(): array
    {
        return ['sk_date' => 'date', 'is_active' => 'boolean'];
    }

    public function year(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(CommitteeMember::class)->orderBy('sort_order')->orderBy('id');
    }
}
