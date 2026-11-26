<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\PpdbTrack;

class PpdbTrackController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => PpdbTrack::class, 'route' => 'tracks', 'perm' => 'ppdb', 'manage' => 'ppdb.settings',
            'title' => 'Jalur Pendaftaran', 'singular' => 'jalur', 'icon' => 'route',
            'subtitle' => 'Jalur seleksi PPDB (misalnya prestasi, zonasi, afirmasi). Setiap jalur punya kuota dan syarat sendiri.',
            'search' => ['name', 'code'], 'orderBy' => ['sort_order', 'asc'], 'withCount' => ['applicants'], 'export' => false,
            'guard' => ['applicants' => 'data pendaftar', 'quotas' => 'kuota PPDB'],
            'columns' => [
                ['key' => 'name', 'label' => 'Jalur', 'type' => 'title', 'sub' => 'description'],
                ['key' => 'code', 'label' => 'Kode', 'type' => 'code'],
                ['key' => 'requirements', 'label' => 'Persyaratan Khusus', 'wrap' => true, 'value' => fn ($r) => excerpt($r->requirements, 70)],
                ['key' => 'applicants_count', 'label' => 'Pendaftar', 'type' => 'number'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Jalur', 'type' => 'text', 'required' => true, 'placeholder' => 'Jalur Prestasi', 'rules' => 'required|string|max:80'],
                ['name' => 'code', 'label' => 'Kode', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'alpha_dash', 'max:20'], 'placeholder' => 'PRESTASI'],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'span' => 2],
                ['name' => 'requirements', 'label' => 'Persyaratan Khusus', 'type' => 'textarea', 'span' => 2, 'rows' => 4, 'hint' => 'Tampil di halaman informasi PPDB. Satu persyaratan per baris.'],
                ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Jalur dibuka', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
