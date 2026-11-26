<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Major;

class MajorController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Major::class, 'route' => 'majors', 'perm' => 'academic',
            'title' => 'Jurusan / Peminatan', 'singular' => 'jurusan', 'icon' => 'book-open',
            'subtitle' => 'Program peminatan yang tersedia di sekolah. Dipakai pada PPDB, kuota, kelas, dan siswa.',
            'search' => ['name', 'code'], 'orderBy' => ['name', 'asc'], 'withCount' => ['students', 'classrooms'],
            'guard' => ['students' => 'data siswa', 'classrooms' => 'data kelas', 'quotas' => 'kuota PPDB'],
            'export' => false,
            'columns' => [
                ['key' => 'name', 'label' => 'Jurusan', 'type' => 'title', 'sub' => 'description'],
                ['key' => 'code', 'label' => 'Kode', 'type' => 'code'],
                ['key' => 'color', 'label' => 'Warna', 'type' => 'tone'],
                ['key' => 'students_count', 'label' => 'Siswa', 'type' => 'number'],
                ['key' => 'classrooms_count', 'label' => 'Kelas', 'type' => 'number'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Jurusan', 'type' => 'text', 'required' => true, 'placeholder' => 'Matematika dan Ilmu Pengetahuan Alam'],
                ['name' => 'code', 'label' => 'Kode', 'type' => 'text', 'required' => true, 'unique' => true, 'rules' => ['required', 'string', 'max:20', 'alpha_dash'], 'placeholder' => 'MIPA'],
                ['name' => 'color', 'label' => 'Warna', 'type' => 'tone', 'options' => Major::COLORS, 'default' => 'emerald', 'rules' => 'required|in:'.implode(',', Major::COLORS)],
                ['name' => 'icon', 'label' => 'Ikon', 'type' => 'icon', 'options' => Major::ICONS, 'default' => 'book-open', 'rules' => 'required|in:'.implode(',', Major::ICONS)],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'span' => 2, 'rules' => 'nullable|string|max:500'],
                ['name' => 'is_active', 'label' => 'Jurusan aktif (tampil pada PPDB)', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
