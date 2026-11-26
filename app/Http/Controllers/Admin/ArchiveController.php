<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Archive;
use App\Models\ArchiveCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** E-Arsip: penyimpanan digital surat & dokumen. Berkas disimpan privat dan hanya dapat diunduh lewat login. */
class ArchiveController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Archive::class, 'route' => 'archives', 'perm' => 'archives', 'manage' => 'archives.manage', 'show' => true, 'upload' => 'archives',
            'title' => 'E-Arsip', 'singular' => 'arsip', 'icon' => 'archive', 'width' => 'max-w-3xl',
            'subtitle' => 'Arsip digital surat masuk/keluar, SK, laporan, dan dokumen internal. Berkas tersimpan privat.',
            'search' => ['title', 'number', 'party', 'tags', 'description'], 'with' => ['category'], 'orderBy' => ['date', 'desc'], 'sortable' => ['date', 'title', 'number'],
            'actions' => [['label' => 'Kategori', 'icon' => 'tags', 'href' => fn () => route('archive-categories.index')]],
            'filters' => [
                ['name' => 'kind', 'label' => 'Semua Jenis', 'options' => labels(Archive::KINDS)],
                ['name' => 'category_id', 'label' => 'Semua Kategori', 'relation' => [ArchiveCategory::class, 'name']],
                ['name' => 'year', 'label' => 'Semua Tahun', 'options' => \App\Support\Opt::years(8, 0), 'callback' => fn (Builder $q, $v) => $q->whereYear('date', $v)],
            ],
            'columns' => [
                ['key' => 'title', 'label' => 'Arsip', 'type' => 'title', 'sub' => fn ($r) => ($r->number ?: 'tanpa nomor').($r->party ? ' · '.$r->party : '')],
                ['key' => 'kind', 'label' => 'Jenis', 'type' => 'badge', 'badges' => Archive::KINDS],
                ['key' => 'category', 'label' => 'Kategori', 'value' => fn ($r) => $r->category?->name],
                ['key' => 'date', 'label' => 'Tanggal', 'type' => 'date'],
                ['key' => 'file', 'label' => 'Berkas', 'type' => 'file'],
                ['key' => 'is_confidential', 'label' => 'Akses', 'type' => 'bool', 'labels' => ['Rahasia', 'Umum']],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Perihal / Judul Arsip', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:250', 'span' => 2],
                ['name' => 'kind', 'label' => 'Jenis Arsip', 'type' => 'select', 'options' => labels(Archive::KINDS), 'required' => true, 'default' => 'dokumen'],
                ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'relation' => [ArchiveCategory::class, 'name'], 'empty' => '— Tanpa kategori —'],
                ['name' => 'number', 'label' => 'Nomor Surat / Dokumen', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'placeholder' => '421.3/012/SMA-CN/XI/2026'],
                ['name' => 'date', 'label' => 'Tanggal Dokumen', 'type' => 'date', 'required' => true, 'default' => date('Y-m-d')],
                ['name' => 'party', 'label' => 'Asal / Tujuan Surat', 'type' => 'text', 'span' => 2, 'rules' => 'nullable|string|max:150'],
                ['name' => 'tags', 'label' => 'Tag (pisahkan koma)', 'type' => 'text', 'span' => 2, 'rules' => 'nullable|string|max:250'],
                ['name' => 'description', 'label' => 'Ringkasan Isi', 'type' => 'textarea', 'span' => 2, 'rows' => 2],
                ['name' => 'file', 'label' => 'Berkas Digital (PDF/Word/Excel/gambar/ZIP, maks 15 MB)', 'type' => 'file', 'private' => true, 'span' => 2, 'dir' => 'archives', 'max' => 15360,
                    'meta' => ['file_size' => 'size', 'file_ext' => 'ext'], 'mimes' => 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png'],
                ['name' => 'is_confidential', 'label' => 'Rahasia (hanya pengelola arsip, kepala sekolah & admin yang dapat mengunduh)', 'type' => 'checkbox', 'span' => 2],
            ],
        ];
    }

    protected function scope(Builder $query, Request $request): void
    {
        // Metadata arsip rahasia tetap tampak, tetapi berkas dibatasi pada route unduh.
    }

    protected function prepare(array &$data, Request $request, ?Model $model): void
    {
        if (! $model) {
            $data['created_by'] = auth()->id();
        }
    }

    protected function stats(): array
    {
        return [
            ['label' => 'Total Arsip', 'value' => number_format(Archive::count(), 0, ',', '.'), 'icon' => 'archive', 'tone' => 'emerald'],
            ['label' => 'Surat Masuk', 'value' => Archive::where('kind', 'surat_masuk')->count(), 'icon' => 'inbox', 'tone' => 'sky'],
            ['label' => 'Surat Keluar', 'value' => Archive::where('kind', 'surat_keluar')->count(), 'icon' => 'send', 'tone' => 'indigo'],
            ['label' => 'Ukuran Berkas', 'value' => file_size_label((int) Archive::sum('file_size')), 'icon' => 'database', 'tone' => 'amber'],
        ];
    }

    protected function rowActions(Model $row): array
    {
        return $row->file && $this->canDownload($row) ? [['label' => 'Unduh berkas', 'icon' => 'download', 'href' => route('archives.file', $row->id)]] : [];
    }

    private function canDownload(Archive $a): bool
    {
        $u = auth()->user();

        return ! $a->is_confidential || $u->can('archives.manage') || in_array($u->role, ['kepsek', 'admin'], true);
    }

    public function file(int $id)
    {
        $a = Archive::findOrFail($id);
        abort_unless($this->canDownload($a), 403, 'Arsip ini bersifat rahasia.');
        $path = private_path($a->file);
        abort_unless($path, 404, 'Berkas tidak ditemukan.');
        activity('export', "Mengunduh arsip: {$a->title}", $a);

        return response()->download($path, \Illuminate\Support\Str::slug($a->title).'.'.($a->file_ext ?: pathinfo($path, PATHINFO_EXTENSION)));
    }
}
