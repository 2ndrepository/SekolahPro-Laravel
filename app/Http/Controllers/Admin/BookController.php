<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Book::class, 'route' => 'books', 'perm' => 'library', 'manage' => 'library.manage', 'upload' => 'books',
            'title' => 'Koleksi Buku', 'singular' => 'buku', 'icon' => 'library', 'width' => 'max-w-3xl',
            'subtitle' => 'Katalog perpustakaan. Jumlah tersedia dihitung otomatis dari stok dikurangi buku yang sedang dipinjam.',
            'search' => ['title', 'author', 'isbn', 'publisher'], 'with' => ['category'], 'orderBy' => ['title', 'asc'], 'sortable' => ['title', 'author', 'year'],
            'guard' => ['loans' => 'riwayat peminjaman'],
            'actions' => [['label' => 'Kategori', 'icon' => 'tags', 'href' => fn () => route('book-categories.index')]],
            'filters' => [
                ['name' => 'category_id', 'label' => 'Semua Kategori', 'relation' => [BookCategory::class, 'name']],
                ['name' => 'stock_state', 'label' => 'Semua Ketersediaan', 'options' => ['ready' => 'Tersedia', 'out' => 'Habis dipinjam'],
                    'callback' => fn ($q, $v) => $v === 'ready' ? $q->where('available', '>', 0) : $q->where('available', '<=', 0)],
            ],
            'columns' => [
                ['key' => 'cover', 'label' => '', 'type' => 'image', 'size' => 'h-14 w-10'],
                ['key' => 'title', 'label' => 'Buku', 'type' => 'title', 'sub' => fn ($r) => $r->author.($r->year ? ' · '.$r->year : '')],
                ['key' => 'category', 'label' => 'Kategori', 'value' => fn ($r) => $r->category?->name, 'sub' => fn ($r) => $r->isbn ? 'ISBN '.$r->isbn : null],
                ['key' => 'shelf', 'label' => 'Rak'],
                ['key' => 'stock', 'label' => 'Tersedia / Stok', 'value' => fn ($r) => $r->available.' / '.$r->stock],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'import' => [
                'fields' => ['isbn', 'title', 'author', 'publisher', 'year', 'category_id', 'shelf', 'stock'],
                'example' => ['isbn' => '9786020000001', 'title' => 'Judul Buku Contoh', 'author' => 'Penulis Contoh', 'publisher' => 'Penerbit Contoh', 'year' => date('Y'), 'shelf' => 'A-01', 'stock' => 3],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Buku', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:250', 'span' => 2],
                ['name' => 'author', 'label' => 'Penulis', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
                ['name' => 'publisher', 'label' => 'Penerbit', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                ['name' => 'isbn', 'label' => 'ISBN', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                ['name' => 'year', 'label' => 'Tahun Terbit', 'type' => 'number', 'min' => 1900, 'rules' => 'nullable|integer|min:1900|max:'.(date('Y') + 1)],
                ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'relation' => [BookCategory::class, 'name'], 'empty' => '— Tanpa kategori —'],
                ['name' => 'shelf', 'label' => 'Lokasi Rak', 'type' => 'text', 'rules' => 'nullable|string|max:40', 'placeholder' => 'A-03'],
                ['name' => 'stock', 'label' => 'Jumlah Eksemplar', 'type' => 'number', 'required' => true, 'default' => 1, 'min' => 0, 'rules' => 'required|integer|min:0|max:9999'],
                ['name' => 'cover', 'label' => 'Sampul Buku', 'type' => 'image', 'max' => 2048],
                ['name' => 'description', 'label' => 'Sinopsis', 'type' => 'textarea', 'span' => 2, 'rows' => 2],
                ['name' => 'is_active', 'label' => 'Tampilkan di katalog', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }

    protected function prepare(array &$data, Request $request, ?Model $model): void
    {
        $borrowed = $model ? $model->loans()->where('status', 'borrowed')->count() : 0;
        if ((int) $data['stock'] < $borrowed) {
            throw ValidationException::withMessages(['stock' => "Stok tidak boleh kurang dari buku yang sedang dipinjam ({$borrowed})."]);
        }
        $data['available'] = (int) $data['stock'] - $borrowed;
    }

    protected function stats(): array
    {
        return [
            ['label' => 'Judul Buku', 'value' => number_format(Book::count(), 0, ',', '.'), 'icon' => 'library', 'tone' => 'emerald'],
            ['label' => 'Total Eksemplar', 'value' => number_format((int) Book::sum('stock'), 0, ',', '.'), 'icon' => 'book-open', 'tone' => 'indigo'],
            ['label' => 'Tersedia', 'value' => number_format((int) Book::sum('available'), 0, ',', '.'), 'icon' => 'circle-check', 'tone' => 'teal'],
            ['label' => 'Sedang Dipinjam', 'value' => number_format((int) Book::sum('stock') - (int) Book::sum('available'), 0, ',', '.'), 'icon' => 'repeat', 'tone' => 'amber'],
        ];
    }
}
