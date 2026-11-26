<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Alumnus;
use App\Models\Major;
use App\Support\Opt;

class AlumniController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Alumnus::class, 'route' => 'alumni', 'perm' => 'alumni', 'form' => 'page', 'upload' => 'alumni',
            'title' => 'Data Alumni', 'singular' => 'alumni', 'icon' => 'award',
            'subtitle' => 'Lulusan sekolah, kegiatan setelah lulus, dan testimoni yang dapat ditampilkan di website.',
            'search' => ['name', 'institution', 'position', 'nis'], 'with' => ['major'], 'orderBy' => ['graduation_year', 'desc'],
            'sortable' => ['name', 'graduation_year'],
            'filters' => [
                ['name' => 'graduation_year', 'label' => 'Semua Angkatan', 'options' => Opt::years(25, 0)],
                ['name' => 'major_id', 'label' => 'Semua Jurusan', 'relation' => [Major::class, 'name']],
                ['name' => 'activity_type', 'label' => 'Semua Kegiatan', 'options' => labels(Alumnus::ACTIVITIES)],
                ['name' => 'is_published', 'label' => 'Semua Tampilan', 'options' => ['1' => 'Tampil di website', '0' => 'Disembunyikan']],
            ],
            'columns' => [
                ['key' => 'name', 'label' => 'Alumni', 'type' => 'avatar', 'sub' => fn ($r) => $r->major?->name],
                ['key' => 'graduation_year', 'label' => 'Lulus'],
                ['key' => 'activity_type', 'label' => 'Kegiatan', 'type' => 'badge', 'badges' => Alumnus::ACTIVITIES],
                ['key' => 'institution', 'label' => 'Kampus / Perusahaan', 'sub' => 'position'],
                ['key' => 'is_published', 'label' => 'Di Website', 'type' => 'bool', 'labels' => ['Tampil', 'Sembunyi']],
            ],
            'import' => [
                'fields' => ['name', 'gender', 'graduation_year', 'major_id', 'activity_type', 'institution', 'position', 'phone', 'email'],
                'example' => ['name' => 'Contoh Alumni', 'gender' => 'Perempuan', 'graduation_year' => date('Y') - 2, 'activity_type' => 'Kuliah', 'institution' => 'Universitas Contoh', 'position' => 'Teknik Informatika', 'phone' => '081200000000', 'email' => 'alumni@contoh.id'],
            ],
            'fields' => [
                ['section' => 'Identitas'],
                ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:120'],
                ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => Opt::gender(), 'required' => true, 'default' => 'L'],
                ['name' => 'nis', 'label' => 'NIS', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                ['name' => 'nisn', 'label' => 'NISN', 'type' => 'text', 'rules' => 'nullable|string|max:20'],
                ['name' => 'graduation_year', 'label' => 'Tahun Lulus', 'type' => 'select', 'options' => Opt::years(30, 0), 'required' => true, 'default' => date('Y')],
                ['name' => 'major_id', 'label' => 'Jurusan', 'type' => 'select', 'relation' => [Major::class, 'name']],
                ['name' => 'photo', 'label' => 'Foto', 'type' => 'image'],
                ['section' => 'Kontak'],
                ['name' => 'phone', 'label' => 'No. HP / WhatsApp', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                ['name' => 'address', 'label' => 'Alamat / Domisili', 'type' => 'textarea', 'span' => 2],
                ['section' => 'Kegiatan Setelah Lulus'],
                ['name' => 'activity_type', 'label' => 'Kegiatan', 'type' => 'select', 'options' => labels(Alumnus::ACTIVITIES), 'required' => true, 'default' => 'kuliah'],
                ['name' => 'institution', 'label' => 'Kampus / Perusahaan / Usaha', 'type' => 'text'],
                ['name' => 'position', 'label' => 'Program Studi / Jabatan', 'type' => 'text'],
                ['name' => 'testimonial', 'label' => 'Testimoni untuk sekolah', 'type' => 'textarea', 'span' => 2, 'rows' => 4],
                ['name' => 'is_published', 'label' => 'Tampilkan di halaman Alumni website', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function stats(): array
    {
        return [
            ['label' => 'Total Alumni', 'value' => number_format(Alumnus::count(), 0, ',', '.'), 'icon' => 'award', 'tone' => 'emerald'],
            ['label' => 'Kuliah', 'value' => Alumnus::where('activity_type', 'kuliah')->count(), 'icon' => 'graduation-cap', 'tone' => 'indigo'],
            ['label' => 'Bekerja / Wirausaha', 'value' => Alumnus::whereIn('activity_type', ['bekerja', 'wirausaha'])->count(), 'icon' => 'briefcase-business', 'tone' => 'amber'],
            ['label' => 'Testimoni Tampil', 'value' => Alumnus::where('is_published', true)->count(), 'icon' => 'message-square-warning', 'tone' => 'pink'],
        ];
    }
}
