<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use LogsActivity;

    public const CATEGORIES = ['Formulir', 'Panduan', 'Kalender & Jadwal', 'Pengumuman Resmi', 'Materi Belajar', 'Umum'];

    protected $guarded = [];

    protected string $logLabelText = 'berkas unduhan';

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }

    public function fileUrl(): string
    {
        return route('downloads.file', $this->id);
    }

    public function sizeLabel(): string
    {
        return file_size_label((int) $this->file_size);
    }
}
