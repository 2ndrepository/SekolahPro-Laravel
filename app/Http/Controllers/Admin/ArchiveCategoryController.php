<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\ArchiveCategory;
use App\Support\Opt;

class ArchiveCategoryController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => ArchiveCategory::class, 'route' => 'archive-categories', 'perm' => 'archives', 'manage' => 'archives.manage',
            'title' => 'Kategori Arsip', 'singular' => 'kategori arsip', 'icon' => 'tags', 'width' => 'max-w-lg',
            'search' => ['name', 'code'], 'orderBy' => ['name', 'asc'], 'withCount' => ['archives'], 'guard' => ['archives' => 'arsip'], 'export' => false,
            'actions' => [['label' => 'Kembali ke E-Arsip', 'icon' => 'arrow-left', 'href' => fn () => route('archives.index')]],
            'columns' => [
                ['key' => 'name', 'label' => 'Kategori', 'type' => 'title'],
                ['key' => 'code', 'label' => 'Kode', 'type' => 'code'],
                ['key' => 'color', 'label' => 'Warna', 'type' => 'tone'],
                ['key' => 'archives_count', 'label' => 'Arsip', 'type' => 'number'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:100', 'span' => 2],
                ['name' => 'code', 'label' => 'Kode (untuk nomor surat)', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'alpha_dash', 'max:20'], 'placeholder' => 'KEP'],
                ['name' => 'color', 'label' => 'Warna', 'type' => 'tone', 'options' => Opt::tones(), 'default' => 'sky', 'rules' => 'required|in:'.implode(',', Opt::tones())],
            ],
        ];
    }
}
