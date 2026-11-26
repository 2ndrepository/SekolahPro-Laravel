<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Major extends Model
{
    use LogsActivity;

    public const COLORS = ['emerald', 'indigo', 'sky', 'amber', 'rose', 'violet', 'teal', 'orange', 'pink'];

    public const ICONS = ['book-open', 'target', 'cpu', 'code', 'briefcase-business', 'palette', 'scale', 'sparkles', 'building-2', 'chart-column', 'wrench', 'globe'];

    protected $guarded = [];

    protected string $logLabelText = 'jurusan';

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function classrooms(): HasMany
    {
        return $this->hasMany(Classroom::class);
    }

    public function quotas(): HasMany
    {
        return $this->hasMany(PpdbQuota::class);
    }
}
