<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use LogsActivity;

    public const STATUSES = ['PNS' => 'PNS', 'PPPK' => 'PPPK', 'GTY' => 'Guru Tetap Yayasan', 'GTT' => 'Guru Tidak Tetap', 'Honorer' => 'Honorer'];

    public const POSITIONS = ['Kepala Sekolah', 'Wakil Kepala Sekolah', 'Guru Mata Pelajaran', 'Wali Kelas', 'Guru BK', 'Pustakawan', 'Staf Tata Usaha', 'Bendahara'];

    protected $guarded = [];

    protected string $logLabelText = 'guru';

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'join_date' => 'date', 'is_active' => 'boolean', 'show_on_site' => 'boolean'];
    }

    public function classrooms(): HasMany
    {
        return $this->hasMany(Classroom::class, 'homeroom_teacher_id');
    }

    public function photoUrl(): ?string
    {
        return upload_url($this->photo);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim(preg_replace('/^(Dr\.|Dra\.|Drs\.|H\.|Hj\.)\s*/u', '', $this->name)));

        return mb_strtoupper(mb_substr($parts[0] ?? '?', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
    }
}
