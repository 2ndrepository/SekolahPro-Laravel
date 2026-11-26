<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use LogsActivity;

    public const LEVELS = ['sekolah' => 'Sekolah', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten/Kota', 'provinsi' => 'Provinsi', 'nasional' => 'Nasional', 'internasional' => 'Internasional'];

    protected $guarded = [];

    protected string $logLabelText = 'prestasi';

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function imageUrl(): ?string
    {
        return upload_url($this->image);
    }
}
