<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\SeoRedirect;

class RedirectController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => SeoRedirect::class, 'route' => 'redirects', 'perm' => 'seo', 'manage' => 'seo.manage',
            'title' => 'Pengalihan URL', 'singular' => 'pengalihan', 'icon' => 'external-link', 'width' => 'max-w-xl',
            'subtitle' => 'Alihkan alamat lama ke alamat baru (301/302) agar peringkat SEO tidak hilang.',
            'search' => ['from_path', 'to_url'], 'orderBy' => ['id', 'desc'], 'export' => false,
            'actions' => [['label' => 'Kembali ke SEO', 'icon' => 'arrow-left', 'href' => fn () => route('seo.index')]],
            'columns' => [
                ['key' => 'from_path', 'label' => 'Dari', 'type' => 'code'],
                ['key' => 'to_url', 'label' => 'Ke'],
                ['key' => 'status_code', 'label' => 'Kode'],
                ['key' => 'hits', 'label' => 'Dikunjungi', 'type' => 'number'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'from_path', 'label' => 'Alamat Lama (path)', 'type' => 'text', 'unique' => true, 'span' => 2, 'placeholder' => '/berita-lama', 'rules' => ['required', 'string', 'max:250', 'regex:/^\/[^\s]*$/']],
                ['name' => 'to_url', 'label' => 'Tujuan (path atau URL penuh)', 'type' => 'text', 'span' => 2, 'placeholder' => '/berita', 'rules' => ['required', 'string', 'max:500', 'regex:/^(\/|https?:\/\/)\S*$/']],
                ['name' => 'status_code', 'label' => 'Jenis', 'type' => 'select', 'options' => ['301' => '301 — Permanen', '302' => '302 — Sementara'], 'required' => true, 'default' => '301'],
                ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
