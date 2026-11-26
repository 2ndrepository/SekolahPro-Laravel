<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class GalleryController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Gallery::class, 'route' => 'galleries', 'perm' => 'media', 'manage' => 'media.manage', 'upload' => 'galleries', 'show' => true, 'showView' => 'galleries.manage',
            'title' => 'Galeri Foto', 'singular' => 'album', 'icon' => 'image', 'width' => 'max-w-xl',
            'subtitle' => 'Kelola album kegiatan. Buka album untuk mengunggah banyak foto sekaligus.',
            'search' => ['title', 'description'], 'orderBy' => ['event_date', 'desc'], 'withCount' => ['photos'], 'export' => false,
            'columns' => [
                ['key' => 'cover', 'label' => 'Sampul', 'type' => 'image', 'size' => 'h-12 w-20'],
                ['key' => 'title', 'label' => 'Album', 'type' => 'title', 'sub' => fn ($r) => $r->photos_count.' foto'],
                ['key' => 'event_date', 'label' => 'Tanggal Kegiatan', 'type' => 'date'],
                ['key' => 'is_published', 'label' => 'Status', 'type' => 'bool', 'labels' => ['Tampil', 'Draft']],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Album', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:150', 'span' => 2],
                ['name' => 'event_date', 'label' => 'Tanggal Kegiatan', 'type' => 'date'],
                ['name' => 'is_published', 'label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'span' => 2],
                ['name' => 'cover', 'label' => 'Foto Sampul (opsional)', 'type' => 'image', 'max' => 3072, 'span' => 2, 'hint' => 'Bila kosong memakai foto pertama album.'],
            ],
        ];
    }

    protected function showData(Model $model): array
    {
        return ['photos' => $model->photos()->get()];
    }

    protected function deleting(Model $model): void
    {
        foreach ($model->photos as $p) {
            delete_upload($p->image);
        }
    }

    public function addPhotos(Request $request, int $id)
    {
        $gallery = Gallery::findOrFail($id);
        $request->validate([
            'photos' => ['required', 'array', 'max:20'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], ['photos.required' => 'Pilih minimal satu foto.', 'photos.*.image' => 'Berkas harus berupa gambar.', 'photos.*.max' => 'Ukuran tiap foto maksimal 4 MB.'], ['photos' => 'foto']);

        $n = 0;
        foreach ($request->file('photos') as $file) {
            GalleryPhoto::create(['gallery_id' => $gallery->id, 'image' => upload_image($file, 'galleries'), 'sort_order' => $gallery->photos()->count() + 1]);
            $n++;
        }
        activity('create', "Menambah {$n} foto ke album {$gallery->title}", $gallery);

        return back()->with('success', "{$n} foto berhasil diunggah.");
    }

    public function updatePhoto(Request $request, int $id, int $photo)
    {
        $p = GalleryPhoto::where('gallery_id', $id)->findOrFail($photo);
        $data = $request->validate(['caption' => ['nullable', 'string', 'max:200']]);
        $p->update($data);
        if ($request->boolean('as_cover')) {
            Gallery::findOrFail($id)->update(['cover' => $p->image]);
        }

        return back()->with('success', 'Foto diperbarui.');
    }

    public function removePhoto(int $id, int $photo)
    {
        $p = GalleryPhoto::where('gallery_id', $id)->findOrFail($photo);
        $g = Gallery::findOrFail($id);
        if ($g->cover === $p->image) {
            $g->update(['cover' => null]);
        }
        delete_upload($p->image);
        $p->delete();

        return back()->with('success', 'Foto dihapus.');
    }
}
