<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Download;
use App\Support\Opt;

class DownloadController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Download::class, 'route' => 'downloads', 'perm' => 'downloads', 'manage' => 'downloads.manage', 'upload' => 'downloads',
            'title' => 'Pusat Unduhan', 'singular' => 'berkas', 'icon' => 'file-down', 'width' => 'max-w-xl',
            'subtitle' => 'Berkas yang dapat diunduh publik: formulir, panduan, kalender akademik, dan lainnya.',
            'search' => ['title', 'description'], 'orderBy' => ['id', 'desc'], 'sortable' => ['title', 'downloads_count'], 'export' => false,
            'filters' => [['name' => 'category', 'label' => 'Semua Kategori', 'options' => Opt::same(Download::CATEGORIES)]],
            'columns' => [
                ['key' => 'title', 'label' => 'Berkas', 'type' => 'title', 'sub' => fn ($r) => $r->category.' · '.$r->sizeLabel()],
                ['key' => 'file', 'label' => 'Tipe', 'type' => 'file'],
                ['key' => 'downloads_count', 'label' => 'Diunduh', 'type' => 'number'],
                ['key' => 'created_at', 'label' => 'Diunggah', 'type' => 'date'],
                ['key' => 'is_public', 'label' => 'Status', 'type' => 'bool', 'labels' => ['Publik', 'Disembunyikan']],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Berkas', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:200', 'span' => 2],
                ['name' => 'category', 'label' => 'Kategori', 'type' => 'select', 'options' => Opt::same(Download::CATEGORIES), 'required' => true, 'default' => 'Umum'],
                ['name' => 'is_public', 'label' => 'Tampilkan ke publik', 'type' => 'checkbox', 'default' => true],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'span' => 2, 'rows' => 2],
                ['name' => 'file', 'label' => 'Berkas (PDF/Word/Excel/PPT/ZIP, maks 10 MB)', 'type' => 'file', 'create_required' => true, 'span' => 2, 'dir' => 'downloads',
                    'meta' => ['file_size' => 'size', 'file_ext' => 'ext'], 'mimes' => 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png'],
            ],
        ];
    }
}
