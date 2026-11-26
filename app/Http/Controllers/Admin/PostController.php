<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PostController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Post::class, 'route' => 'posts', 'perm' => 'posts', 'manage' => 'posts.manage', 'form' => 'page', 'upload' => 'posts',
            'title' => 'Berita & Pengumuman', 'singular' => 'tulisan', 'icon' => 'newspaper',
            'subtitle' => 'Tulis berita, pengumuman, dan artikel sekolah. Tulisan berstatus Terbit tampil di website.',
            'search' => ['title', 'excerpt'], 'with' => ['category', 'author'], 'orderBy' => ['id', 'desc'], 'sortable' => ['title', 'published_at', 'views'],
            'actions' => [['label' => 'Kategori', 'icon' => 'tags', 'href' => fn () => route('post-categories.index')]],
            'filters' => [
                ['name' => 'type', 'label' => 'Semua Jenis', 'options' => Post::TYPES],
                ['name' => 'status', 'label' => 'Semua Status', 'options' => labels(Post::STATUSES)],
                ['name' => 'category_id', 'label' => 'Semua Kategori', 'relation' => [PostCategory::class, 'name']],
            ],
            'columns' => [
                ['key' => 'cover', 'label' => '', 'type' => 'image'],
                ['key' => 'title', 'label' => 'Judul', 'type' => 'title', 'sub' => fn ($r) => Post::TYPES[$r->type].' · '.($r->category?->name ?? 'Tanpa kategori')],
                ['key' => 'author', 'label' => 'Penulis', 'value' => fn ($r) => $r->author?->name],
                ['key' => 'published_at', 'label' => 'Terbit', 'type' => 'date'],
                ['key' => 'views', 'label' => 'Dibaca', 'type' => 'number'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'badges' => Post::STATUSES],
            ],
            'rowActions' => true,
            'fields' => [
                ['section' => 'Tulisan'],
                ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:200', 'span' => 2],
                ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'slug', 'from' => 'title', 'unique' => true, 'span' => 2, 'hint' => 'Kosongkan untuk dibuat otomatis.'],
                ['name' => 'type', 'label' => 'Jenis', 'type' => 'select', 'options' => Post::TYPES, 'required' => true, 'default' => 'berita'],
                ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'relation' => [PostCategory::class, 'name'], 'empty' => '— Tanpa kategori —'],
                ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 2, 'span' => 2, 'rules' => 'nullable|string|max:400', 'hint' => 'Tampil pada daftar berita dan hasil pencarian.'],
                ['name' => 'content', 'label' => 'Isi Tulisan', 'type' => 'richtext', 'span' => 2],
                ['name' => 'cover', 'label' => 'Gambar Sampul', 'type' => 'image', 'max' => 3072],
                ['section' => 'Penerbitan'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => labels(Post::STATUSES), 'required' => true, 'default' => 'published'],
                ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'date', 'hint' => 'Tanggal di masa depan = terbit terjadwal.'],
                ['name' => 'is_featured', 'label' => 'Jadikan berita utama', 'type' => 'checkbox'],
                ['section' => 'Optimasi Mesin Pencari (SEO)'],
                ['name' => 'seo_title', 'label' => 'Judul SEO', 'type' => 'text', 'span' => 2, 'rules' => 'nullable|string|max:160', 'hint' => 'Ideal 40–60 karakter.'],
                ['name' => 'seo_description', 'label' => 'Deskripsi SEO', 'type' => 'textarea', 'rows' => 2, 'span' => 2, 'rules' => 'nullable|string|max:300', 'hint' => 'Ideal 120–160 karakter.'],
                ['name' => 'seo_keywords', 'label' => 'Kata Kunci', 'type' => 'text', 'span' => 2, 'rules' => 'nullable|string|max:300'],
            ],
        ];
    }

    protected function prepare(array &$data, Request $request, ?Model $model): void
    {
        if (! $model) {
            $data['author_id'] = auth()->id();
        }
        if (($data['status'] ?? null) === 'published' && empty($data['published_at'])) {
            $data['published_at'] = $model?->published_at ?? now();
        }
    }

    protected function rowActions(Model $row): array
    {
        return $row->status === 'published' ? [['label' => 'Lihat di website', 'icon' => 'external-link', 'href' => $row->url(), 'blank' => true]] : [];
    }
}
