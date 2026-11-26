<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\PostCategory;
use App\Support\Opt;

class PostCategoryController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => PostCategory::class, 'route' => 'post-categories', 'perm' => 'posts', 'manage' => 'posts.manage',
            'title' => 'Kategori Berita', 'singular' => 'kategori', 'icon' => 'tags', 'width' => 'max-w-lg',
            'search' => ['name'], 'orderBy' => ['name', 'asc'], 'withCount' => ['posts'], 'guard' => ['posts' => 'tulisan'], 'export' => false,
            'actions' => [['label' => 'Kembali ke Berita', 'icon' => 'arrow-left', 'href' => fn () => route('posts.index')]],
            'columns' => [
                ['key' => 'name', 'label' => 'Kategori', 'type' => 'title', 'sub' => 'slug'],
                ['key' => 'color', 'label' => 'Warna', 'type' => 'tone'],
                ['key' => 'posts_count', 'label' => 'Tulisan', 'type' => 'number'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:80', 'span' => 2],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'slug', 'from' => 'name', 'unique' => true, 'span' => 2],
                ['name' => 'color', 'label' => 'Warna Label', 'type' => 'tone', 'options' => Opt::tones(), 'default' => 'emerald', 'rules' => 'required|in:'.implode(',', Opt::tones())],
            ],
        ];
    }
}
