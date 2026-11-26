<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected string $logLabelText = 'tahun ajaran';

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];
    }

    public function classrooms(): HasMany
    {
        return $this->hasMany(Classroom::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(PpdbBatch::class);
    }

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }

    /** Tahun ajaran aktif (atau terbaru bila belum ada yang aktif). */
    public static function current(): ?self
    {
        static $cached = false;
        if ($cached === false) {
            $cached = static::where('is_active', true)->first() ?? static::orderByDesc('start_date')->first();
        }

        return $cached;
    }

    /** Tahun ajaran yang dipakai PPDB: tahun ajaran aktif atau yang paling baru yang punya gelombang. */
    public static function forPpdb(): ?self
    {
        return PpdbBatch::query()->where('is_active', true)->orderByDesc('start_date')->first()?->year ?? static::current();
    }
}
