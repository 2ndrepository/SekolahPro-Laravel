<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use LogsActivity;

    public const CATEGORIES = [
        'akademik' => ['Akademik', 'indigo'],
        'ujian' => ['Ujian', 'rose'],
        'libur' => ['Libur', 'amber'],
        'kegiatan' => ['Kegiatan', 'emerald'],
        'rapat' => ['Rapat', 'sky'],
        'ppdb' => ['PPDB', 'teal'],
    ];

    protected $guarded = [];

    protected string $logLabelText = 'agenda';

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'is_public' => 'boolean'];
    }

    public function logName(): string
    {
        return $this->title;
    }

    public function tone(): string
    {
        return self::CATEGORIES[$this->category][1] ?? 'slate';
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category][0] ?? $this->category;
    }

    public function lastDate()
    {
        return $this->end_date ?? $this->start_date;
    }

    public function dateRange(): string
    {
        if (! $this->end_date || $this->end_date->eq($this->start_date)) {
            return tgl($this->start_date, 'd F Y');
        }

        return tgl($this->start_date, 'd M').' – '.tgl($this->end_date, 'd M Y');
    }
}
