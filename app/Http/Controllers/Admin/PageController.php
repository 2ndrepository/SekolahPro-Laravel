<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Page;

class PageController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Page::class, 'route' => 'pages', 'perm' => 'pages', 'manage' => 'pages.manage', 'form' => 'page', 'upload' => 'pages',
            'title' => 'Halaman Website', 'singular' => 'halaman', 'icon' => 'file-text',
            'subtitle' => 'Halaman statis seperti profil, visi misi, sejarah, struktur organisasi. Tampil di menu "Profil" bila diaktifkan.',
            'search' => ['title', 'slug'], 'orderBy' => ['sort_order', 'asc'], 'export' => false,
            'filters' => [['name' => 'is_published', 'label' => 'Semua Status', 'options' => ['1' => 'Terbit', '0' => 'Draft']]],
            'columns' => [
                ['key' => 'title', 'label' => 'Halaman', 'type' => 'title', 'sub' => fn ($r) => '/profil/'.$r->slug],
                ['key' => 'show_in_menu', 'label' => 'Di Menu', 'type' => 'bool', 'labels' => ['Ya', 'Tidak']],
                ['key' => 'sort_order', 'label' => 'Urutan'],
                ['key' => 'is_published', 'label' => 'Status', 'type' => 'bool', 'labels' => ['Terbit', 'Draft']],
                ['key' => 'updated_at', 'label' => 'Diperbarui', 'type' => 'date'],
            ],
            'actions' => [],
            'fields' => [
                ['section' => 'Konten'],
                ['name' => 'title', 'label' => 'Judul Halaman', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:150', 'span' => 2],
                ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'slug', 'from' => 'title', 'unique' => true, 'span' => 2, 'hint' => 'Kosongkan untuk dibuat otomatis dari judul.'],
                ['name' => 'content', 'label' => 'Isi Halaman', 'type' => 'richtext', 'span' => 2],
                ['name' => 'image', 'label' => 'Gambar Utama (opsional)', 'type' => 'image'],
                ['name' => 'sort_order', 'label' => 'Urutan Menu', 'type' => 'number', 'default' => 0],
                ['name' => 'is_published', 'label' => 'Terbitkan halaman', 'type' => 'checkbox', 'default' => true],
                ['name' => 'show_in_menu', 'label' => 'Tampilkan di menu Profil', 'type' => 'checkbox'],
                ['section' => 'Optimasi Mesin Pencari (SEO)'],
                ['name' => 'seo_title', 'label' => 'Judul SEO', 'type' => 'text', 'span' => 2, 'rules' => 'nullable|string|max:160', 'hint' => 'Ideal 40–60 karakter. Kosong = memakai judul halaman.'],
                ['name' => 'seo_description', 'label' => 'Deskripsi SEO', 'type' => 'textarea', 'span' => 2, 'rows' => 2, 'rules' => 'nullable|string|max:300', 'hint' => 'Ideal 120–160 karakter.'],
                ['name' => 'seo_keywords', 'label' => 'Kata Kunci', 'type' => 'text', 'span' => 2, 'rules' => 'nullable|string|max:300', 'hint' => 'Pisahkan dengan koma.'],
            ],
        ];
    }
}
