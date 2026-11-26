<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Archive extends Model
{
    use LogsActivity;

    public const KINDS = [
        'surat_masuk' => ['Surat Masuk', 'sky'],
        'surat_keluar' => ['Surat Keluar', 'indigo'],
        'sk' => ['SK / Keputusan', 'violet'],
        'laporan' => ['Laporan', 'amber'],
        'dokumen' => ['Dokumen Internal', 'emerald'],
        'lainnya' => ['Lainnya', 'slate'],
    ];

    protected $guarded = [];

    protected string $logLabelText = 'arsip';

    protected function casts(): array
    {
        return ['date' => 'date', 'is_confidential' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArchiveCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind][0] ?? $this->kind;
    }

    public function kindTone(): string
    {
        return self::KINDS[$this->kind][1] ?? 'slate';
    }

    public function sizeLabel(): string
    {
        return file_size_label((int) $this->file_size);
    }
}
