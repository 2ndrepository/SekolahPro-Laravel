<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\BookCategory;

class BookCategoryController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => BookCategory::class, 'route' => 'book-categories', 'perm' => 'library', 'manage' => 'library.manage',
            'title' => 'Kategori Buku', 'singular' => 'kategori buku', 'icon' => 'tags', 'width' => 'max-w-lg',
            'search' => ['name', 'code'], 'orderBy' => ['name', 'asc'], 'withCount' => ['books'], 'guard' => ['books' => 'koleksi buku'], 'export' => false,
            'actions' => [['label' => 'Kembali ke Koleksi', 'icon' => 'arrow-left', 'href' => fn () => route('books.index')]],
            'columns' => [
                ['key' => 'name', 'label' => 'Kategori', 'type' => 'title'],
                ['key' => 'code', 'label' => 'Kode (DDC)', 'type' => 'code'],
                ['key' => 'books_count', 'label' => 'Judul Buku', 'type' => 'number'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:100', 'span' => 2],
                ['name' => 'code', 'label' => 'Kode', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'alpha_dash', 'max:20'], 'placeholder' => '510', 'span' => 2],
            ],
        ];
    }
}
