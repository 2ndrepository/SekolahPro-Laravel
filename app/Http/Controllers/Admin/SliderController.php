<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Slider;

class SliderController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Slider::class, 'route' => 'sliders', 'perm' => 'media', 'manage' => 'media.manage', 'upload' => 'sliders',
            'title' => 'Slider Beranda', 'singular' => 'slider', 'icon' => 'images', 'width' => 'max-w-xl',
            'subtitle' => 'Banner utama pada halaman depan website. Urutan tampil mengikuti nomor urut.',
            'search' => ['title', 'subtitle'], 'orderBy' => ['sort_order', 'asc'], 'export' => false,
            'columns' => [
                ['key' => 'image', 'label' => 'Gambar', 'type' => 'image', 'size' => 'h-12 w-20'],
                ['key' => 'title', 'label' => 'Judul', 'type' => 'title', 'sub' => 'subtitle'],
                ['key' => 'button_label', 'label' => 'Tombol', 'sub' => 'button_url'],
                ['key' => 'sort_order', 'label' => 'Urutan'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:150', 'span' => 2],
                ['name' => 'subtitle', 'label' => 'Sub-judul', 'type' => 'textarea', 'rows' => 2, 'span' => 2, 'rules' => 'nullable|string|max:300'],
                ['name' => 'image', 'label' => 'Gambar (disarankan rasio 5:4)', 'type' => 'image', 'max' => 3072, 'span' => 2],
                ['name' => 'button_label', 'label' => 'Teks Tombol', 'type' => 'text', 'rules' => 'nullable|string|max:40'],
                ['name' => 'button_url', 'label' => 'Tautan Tombol', 'type' => 'text', 'rules' => 'nullable|string|max:300', 'placeholder' => '/ppdb'],
                ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'default' => 0],
                ['name' => 'is_active', 'label' => 'Tampilkan', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
