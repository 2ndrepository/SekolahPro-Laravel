<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\Teacher;
use App\Support\Opt;

class TeacherController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Teacher::class, 'route' => 'teachers', 'perm' => 'teachers', 'form' => 'page', 'show' => true,
            'title' => 'Data Guru & Staf', 'singular' => 'guru / staf', 'icon' => 'briefcase-business', 'upload' => 'teachers',
            'subtitle' => 'Data pendidik dan tenaga kependidikan. Yang ditandai "tampil di website" muncul pada halaman Guru & Staf.',
            'search' => ['name', 'nip', 'nuptk', 'subject', 'position'], 'orderBy' => ['name', 'asc'], 'withCount' => ['classrooms'],
            'sortable' => ['name', 'nip'],
            'guard' => ['classrooms' => 'data kelas (wali kelas)'],
            'filters' => [
                ['name' => 'employment_status', 'label' => 'Semua Status Kepegawaian', 'options' => Teacher::STATUSES],
                ['name' => 'position', 'label' => 'Semua Jabatan', 'options' => Opt::same(Teacher::POSITIONS)],
                ['name' => 'is_active', 'label' => 'Semua Status', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']],
            ],
            'columns' => [
                ['key' => 'name', 'label' => 'Nama', 'type' => 'avatar', 'sub' => fn ($r) => 'NIP '.($r->nip ?: '-')],
                ['key' => 'position', 'label' => 'Jabatan', 'sub' => 'subject'],
                ['key' => 'employment_status', 'label' => 'Kepegawaian', 'type' => 'badge', 'badges' => ['PNS' => ['PNS', 'indigo'], 'PPPK' => ['PPPK', 'violet'], 'GTY' => ['GTY', 'emerald'], 'GTT' => ['GTT', 'amber'], 'Honorer' => ['Honorer', 'slate']]],
                ['key' => 'phone', 'label' => 'Kontak', 'sub' => 'email'],
                ['key' => 'show_on_site', 'label' => 'Di Website', 'type' => 'bool', 'labels' => ['Tampil', 'Sembunyi']],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'import' => [
                'fields' => ['nip', 'nuptk', 'name', 'gender', 'birth_place', 'birth_date', 'position', 'subject', 'employment_status', 'education', 'phone', 'email', 'join_date'],
                'example' => ['nip' => '198501012010011001', 'name' => 'Contoh Guru, S.Pd.', 'gender' => 'Laki-laki', 'birth_place' => 'Kota Cendekia', 'birth_date' => '1985-01-01', 'position' => 'Guru Mata Pelajaran', 'subject' => 'Matematika', 'employment_status' => 'PNS', 'education' => 'S1', 'phone' => '081200000000', 'email' => 'guru@contoh.sch.id', 'join_date' => '2010-01-01'],
            ],
            'fields' => [
                ['section' => 'Identitas'],
                ['name' => 'name', 'label' => 'Nama Lengkap (beserta gelar)', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:120'],
                ['name' => 'nip', 'label' => 'NIP', 'type' => 'text', 'unique' => true, 'rules' => 'nullable|string|max:30'],
                ['name' => 'nuptk', 'label' => 'NUPTK', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => Opt::gender(), 'required' => true, 'default' => 'L'],
                ['name' => 'birth_place', 'label' => 'Tempat Lahir', 'type' => 'text'],
                ['name' => 'birth_date', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                ['name' => 'religion', 'label' => 'Agama', 'type' => 'select', 'options' => Opt::religions()],
                ['name' => 'photo', 'label' => 'Foto', 'type' => 'image'],
                ['section' => 'Kepegawaian'],
                ['name' => 'position', 'label' => 'Jabatan', 'type' => 'select', 'options' => Opt::same(Teacher::POSITIONS), 'required' => true, 'default' => 'Guru Mata Pelajaran'],
                ['name' => 'subject', 'label' => 'Mata Pelajaran / Bidang', 'type' => 'text'],
                ['name' => 'employment_status', 'label' => 'Status Kepegawaian', 'type' => 'select', 'options' => Teacher::STATUSES, 'required' => true, 'default' => 'GTY'],
                ['name' => 'education', 'label' => 'Pendidikan Terakhir', 'type' => 'select', 'options' => Opt::same(['SMA', 'D3', 'S1', 'S2', 'S3'])],
                ['name' => 'join_date', 'label' => 'Tanggal Bergabung', 'type' => 'date'],
                ['section' => 'Kontak'],
                ['name' => 'phone', 'label' => 'No. HP / WhatsApp', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'span' => 2],
                ['name' => 'bio', 'label' => 'Profil Singkat (tampil di website)', 'type' => 'textarea', 'span' => 2],
                ['name' => 'show_on_site', 'label' => 'Tampilkan di halaman Guru & Staf website', 'type' => 'checkbox', 'default' => true],
                ['name' => 'is_active', 'label' => 'Aktif mengajar / bekerja', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }

    protected function stats(): array
    {
        $a = Teacher::where('is_active', true);

        return [
            ['label' => 'Total Guru & Staf', 'value' => (clone $a)->count(), 'icon' => 'briefcase-business', 'tone' => 'emerald'],
            ['label' => 'PNS / PPPK', 'value' => (clone $a)->whereIn('employment_status', ['PNS', 'PPPK'])->count(), 'icon' => 'shield-check', 'tone' => 'indigo'],
            ['label' => 'Guru Yayasan', 'value' => (clone $a)->whereIn('employment_status', ['GTY', 'GTT'])->count(), 'icon' => 'users', 'tone' => 'teal'],
            ['label' => 'Wali Kelas', 'value' => \App\Models\Classroom::whereNotNull('homeroom_teacher_id')->distinct('homeroom_teacher_id')->count('homeroom_teacher_id'), 'icon' => 'school', 'tone' => 'amber'],
        ];
    }
}
