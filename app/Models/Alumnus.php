<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alumnus extends Model
{
    use LogsActivity;

    public const ACTIVITIES = [
        'kuliah' => ['Kuliah', 'indigo'],
        'bekerja' => ['Bekerja', 'emerald'],
        'wirausaha' => ['Wirausaha', 'amber'],
        'lainnya' => ['Lainnya', 'slate'],
    ];

    protected $table = 'alumni';

    protected $guarded = [];

    protected string $logLabelText = 'alumni';

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function photoUrl(): ?string
    {
        return upload_url($this->photo);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return mb_strtoupper(mb_substr($parts[0] ?? '?', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
    }
}
