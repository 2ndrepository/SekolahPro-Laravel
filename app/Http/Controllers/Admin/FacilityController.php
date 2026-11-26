<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Facility;

class FacilityController extends CrudController
{
    private const ICONS = ['building-2', 'library', 'flask-conical', 'monitor', 'trophy', 'utensils', 'heart-pulse', 'church', 'bus', 'wifi', 'music', 'dumbbell', 'microscope', 'palette', 'book-open', 'cpu'];

    protected function cfg(): array
    {
        return [
            'model' => Facility::class, 'route' => 'facilities', 'perm' => 'media', 'manage' => 'media.manage', 'upload' => 'facilities',
            'title' => 'Fasilitas Sekolah', 'singular' => 'fasilitas', 'icon' => 'building-2', 'width' => 'max-w-xl',
            'search' => ['name', 'description'], 'orderBy' => ['sort_order', 'asc'], 'export' => false,
            'columns' => [
                ['key' => 'image', 'label' => 'Foto', 'type' => 'image', 'size' => 'h-12 w-20'],
                ['key' => 'name', 'label' => 'Fasilitas', 'type' => 'title', 'sub' => fn ($r) => excerpt($r->description, 70)],
                ['key' => 'sort_order', 'label' => 'Urutan'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Fasilitas', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:120', 'span' => 2],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'span' => 2],
                ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'max' => 3072, 'span' => 2],
                ['name' => 'icon', 'label' => 'Ikon (bila tanpa foto)', 'type' => 'icon', 'options' => self::ICONS, 'default' => 'building-2', 'rules' => 'required|in:'.implode(',', self::ICONS)],
                ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Tampilkan', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
