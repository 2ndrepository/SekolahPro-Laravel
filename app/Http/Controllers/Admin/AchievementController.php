<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Achievement;
use App\Support\Opt;

class AchievementController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Achievement::class, 'route' => 'achievements', 'perm' => 'media', 'manage' => 'media.manage', 'upload' => 'achievements',
            'title' => 'Prestasi', 'singular' => 'prestasi', 'icon' => 'medal', 'width' => 'max-w-xl',
            'search' => ['title', 'person'], 'orderBy' => ['year', 'desc'], 'sortable' => ['year', 'title'],
            'filters' => [['name' => 'level', 'label' => 'Semua Tingkat', 'options' => Achievement::LEVELS], ['name' => 'year', 'label' => 'Semua Tahun', 'options' => Opt::years(10, 0)]],
            'columns' => [
                ['key' => 'image', 'label' => 'Foto', 'type' => 'image', 'size' => 'h-12 w-20'],
                ['key' => 'title', 'label' => 'Prestasi', 'type' => 'title', 'sub' => 'person'],
                ['key' => 'level', 'label' => 'Tingkat', 'type' => 'badge', 'badges' => collect(Achievement::LEVELS)->map(fn ($l) => [$l, 'amber'])->all()],
                ['key' => 'year', 'label' => 'Tahun'],
                ['key' => 'is_published', 'label' => 'Tampil', 'type' => 'bool', 'labels' => ['Ya', 'Tidak']],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Nama Prestasi', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:200', 'span' => 2, 'placeholder' => 'Juara 1 Olimpiade Matematika'],
                ['name' => 'person', 'label' => 'Peraih / Tim', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
                ['name' => 'level', 'label' => 'Tingkat', 'type' => 'select', 'options' => Achievement::LEVELS, 'required' => true, 'default' => 'kabupaten'],
                ['name' => 'year', 'label' => 'Tahun', 'type' => 'select', 'options' => Opt::years(10, 0), 'required' => true, 'default' => date('Y')],
                ['name' => 'description', 'label' => 'Keterangan', 'type' => 'textarea', 'span' => 2],
                ['name' => 'image', 'label' => 'Foto / Piagam', 'type' => 'image', 'max' => 3072, 'span' => 2],
                ['name' => 'is_published', 'label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
