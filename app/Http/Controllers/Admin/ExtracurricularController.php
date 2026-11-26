<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Extracurricular;
use App\Support\Opt;

class ExtracurricularController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Extracurricular::class, 'route' => 'extracurriculars', 'perm' => 'media', 'manage' => 'media.manage', 'upload' => 'extracurriculars',
            'title' => 'Ekstrakurikuler', 'singular' => 'ekstrakurikuler', 'icon' => 'trophy', 'width' => 'max-w-xl',
            'search' => ['name', 'coach', 'category'], 'orderBy' => ['category', 'asc'], 'export' => false,
            'filters' => [['name' => 'category', 'label' => 'Semua Kategori', 'options' => Opt::same(['Olahraga', 'Seni & Budaya', 'Akademik', 'Kepemimpinan', 'Teknologi', 'Umum'])]],
            'columns' => [
                ['key' => 'image', 'label' => 'Foto', 'type' => 'image', 'size' => 'h-12 w-20'],
                ['key' => 'name', 'label' => 'Kegiatan', 'type' => 'title', 'sub' => 'category'],
                ['key' => 'schedule', 'label' => 'Jadwal'],
                ['key' => 'coach', 'label' => 'Pembina'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Kegiatan', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:120'],
                ['name' => 'category', 'label' => 'Kategori', 'type' => 'select', 'options' => Opt::same(['Olahraga', 'Seni & Budaya', 'Akademik', 'Kepemimpinan', 'Teknologi', 'Umum']), 'required' => true, 'default' => 'Umum'],
                ['name' => 'schedule', 'label' => 'Jadwal', 'type' => 'text', 'placeholder' => 'Setiap Jumat, 15.30 – 17.00', 'rules' => 'nullable|string|max:120'],
                ['name' => 'coach', 'label' => 'Pembina', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'span' => 2],
                ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'max' => 3072, 'span' => 2],
                ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Tampilkan', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
