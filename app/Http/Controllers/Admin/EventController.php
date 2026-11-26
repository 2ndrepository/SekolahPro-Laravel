<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class EventController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Event::class, 'route' => 'events', 'perm' => 'events', 'manage' => 'events.manage', 'view_open' => true,
            'title' => 'Agenda Sekolah', 'singular' => 'agenda', 'icon' => 'calendar-check', 'width' => 'max-w-xl',
            'subtitle' => 'Kalender akademik & kegiatan. Agenda publik tampil di website; jadwal PPDB ditambahkan otomatis.',
            'search' => ['title', 'location', 'description'], 'orderBy' => ['start_date', 'desc'], 'sortable' => ['start_date', 'title'],
            'actions' => [['label' => 'Lihat Kalender Publik', 'icon' => 'calendar-days', 'href' => fn () => route('agenda.public')]],
            'filters' => [
                ['name' => 'category', 'label' => 'Semua Kategori', 'options' => labels(Event::CATEGORIES)],
                ['name' => 'time', 'label' => 'Semua Waktu', 'options' => ['upcoming' => 'Mendatang', 'past' => 'Sudah lewat', 'month' => 'Bulan ini'],
                    'callback' => function (Builder $q, $v) {
                        match ($v) {
                            'upcoming' => $q->whereDate('start_date', '>=', today()),
                            'past' => $q->whereDate('start_date', '<', today()),
                            'month' => $q->whereYear('start_date', now()->year)->whereMonth('start_date', now()->month),
                            default => null,
                        };
                    }],
            ],
            'columns' => [
                ['key' => 'title', 'label' => 'Agenda', 'type' => 'title', 'sub' => 'location'],
                ['key' => 'category', 'label' => 'Kategori', 'type' => 'badge', 'badges' => Event::CATEGORIES],
                ['key' => 'when', 'label' => 'Tanggal', 'value' => fn ($r) => $r->dateRange(), 'sub' => fn ($r) => $r->start_time ? $r->start_time.($r->end_time ? ' – '.$r->end_time : '') : null],
                ['key' => 'is_public', 'label' => 'Publik', 'type' => 'bool', 'labels' => ['Ya', 'Internal']],
            ],
            'import' => ['fields' => ['title', 'category', 'start_date', 'end_date', 'start_time', 'end_time', 'location'], 'example' => ['title' => 'Rapat Orang Tua', 'category' => 'Rapat', 'start_date' => date('Y-m-d', strtotime('+7 days')), 'location' => 'Aula']],
            'fields' => [
                ['name' => 'title', 'label' => 'Nama Agenda', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:200', 'span' => 2],
                ['name' => 'category', 'label' => 'Kategori', 'type' => 'select', 'options' => labels(Event::CATEGORIES), 'required' => true, 'default' => 'kegiatan'],
                ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
                ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date', 'required' => true],
                ['name' => 'end_date', 'label' => 'Tanggal Selesai', 'type' => 'date', 'rules' => ['nullable', 'date', 'after_or_equal:start_date'], 'hint' => 'Kosongkan untuk agenda satu hari.'],
                ['name' => 'start_time', 'label' => 'Jam Mulai', 'type' => 'time'],
                ['name' => 'end_time', 'label' => 'Jam Selesai', 'type' => 'time'],
                ['name' => 'description', 'label' => 'Keterangan', 'type' => 'textarea', 'span' => 2],
                ['name' => 'is_public', 'label' => 'Tampilkan di website publik', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }

    protected function stats(): array
    {
        return [
            ['label' => 'Agenda Bulan Ini', 'value' => Event::whereYear('start_date', now()->year)->whereMonth('start_date', now()->month)->count(), 'icon' => 'calendar-days', 'tone' => 'emerald'],
            ['label' => 'Mendatang', 'value' => Event::whereDate('start_date', '>=', today())->count(), 'icon' => 'clock', 'tone' => 'sky'],
            ['label' => 'Ujian', 'value' => Event::where('category', 'ujian')->whereDate('start_date', '>=', today())->count(), 'icon' => 'clipboard-check', 'tone' => 'rose'],
            ['label' => 'Libur', 'value' => Event::where('category', 'libur')->whereDate('start_date', '>=', today())->count(), 'icon' => 'sun', 'tone' => 'amber'],
        ];
    }
}
