<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\DocumentType;
use App\Models\PpdbTrack;

class DocumentTypeController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => DocumentType::class, 'route' => 'document-types', 'perm' => 'ppdb', 'manage' => 'ppdb.settings',
            'title' => 'Syarat Dokumen PPDB', 'singular' => 'syarat dokumen', 'icon' => 'file-check', 'width' => 'max-w-xl',
            'subtitle' => 'Dokumen yang wajib/opsional diunggah pendaftar. Bisa berlaku untuk semua jalur atau jalur tertentu.',
            'search' => ['name'], 'with' => ['track'], 'orderBy' => ['sort_order', 'asc'], 'export' => false,
            'columns' => [
                ['key' => 'name', 'label' => 'Dokumen', 'type' => 'title', 'sub' => 'description'],
                ['key' => 'track', 'label' => 'Berlaku Untuk', 'value' => fn ($r) => $r->track?->name ?? 'Semua jalur'],
                ['key' => 'is_required', 'label' => 'Sifat', 'type' => 'bool', 'labels' => ['Wajib', 'Opsional']],
                ['key' => 'sort_order', 'label' => 'Urutan'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Dokumen', 'type' => 'text', 'required' => true, 'placeholder' => 'Kartu Keluarga', 'rules' => 'required|string|max:100', 'span' => 2],
                ['name' => 'description', 'label' => 'Keterangan', 'type' => 'text', 'span' => 2, 'rules' => 'nullable|string|max:255', 'placeholder' => 'Pindai/foto berwarna, format JPG/PNG/PDF'],
                ['name' => 'track_id', 'label' => 'Berlaku untuk jalur', 'type' => 'select', 'relation' => [PpdbTrack::class, 'name'], 'empty' => '— Semua jalur —'],
                ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'default' => 0],
                ['name' => 'is_required', 'label' => 'Wajib diunggah', 'type' => 'checkbox', 'default' => true],
                ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
