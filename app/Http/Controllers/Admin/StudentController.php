<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Major;
use App\Models\Student;
use App\Support\Opt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StudentController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => Student::class, 'route' => 'students', 'perm' => 'students', 'form' => 'page', 'show' => true, 'showView' => 'students.show',
            'title' => 'Data Siswa', 'singular' => 'siswa', 'icon' => 'graduation-cap', 'upload' => 'students',
            'subtitle' => 'Data induk peserta didik: identitas, orang tua, kelas, dan status.',
            'search' => ['name', 'nis', 'nisn', 'father_name', 'mother_name'], 'with' => ['classroom', 'major'], 'orderBy' => ['name', 'asc'],
            'sortable' => ['name', 'nis', 'entry_year'],
            'guard' => ['payments' => 'data pembayaran', 'loans' => 'riwayat peminjaman perpustakaan'],
            'filters' => [
                ['name' => 'classroom_id', 'label' => 'Semua Kelas', 'relation' => [Classroom::class, 'name']],
                ['name' => 'major_id', 'label' => 'Semua Jurusan', 'relation' => [Major::class, 'name']],
                ['name' => 'status', 'label' => 'Semua Status', 'options' => labels(Student::STATUSES)],
                ['name' => 'gender', 'label' => 'Semua Gender', 'options' => Opt::gender()],
            ],
            'columns' => [
                ['key' => 'name', 'label' => 'Siswa', 'type' => 'avatar', 'sub' => fn ($r) => 'NIS '.($r->nis ?: '-').' · NISN '.($r->nisn ?: '-')],
                ['key' => 'gender', 'label' => 'L/P', 'value' => fn ($r) => $r->gender],
                ['key' => 'classroom', 'label' => 'Kelas', 'value' => fn ($r) => $r->classroom?->name, 'sub' => fn ($r) => $r->major?->name],
                ['key' => 'entry_year', 'label' => 'Angkatan'],
                ['key' => 'parent_phone', 'label' => 'Kontak Orang Tua', 'sub' => 'father_name'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'badges' => Student::STATUSES],
            ],
            'import' => [
                'fields' => ['nis', 'nisn', 'name', 'gender', 'birth_place', 'birth_date', 'religion', 'address', 'phone', 'father_name', 'mother_name', 'parent_phone', 'major_id', 'classroom_id', 'entry_year', 'status'],
                'example' => ['nis' => '', 'nisn' => '0081234567', 'name' => 'Contoh Siswa', 'gender' => 'Laki-laki', 'birth_place' => 'Kota Cendekia', 'birth_date' => '2010-05-17', 'religion' => 'Islam', 'address' => 'Jl. Mawar No. 3', 'phone' => '081200000000', 'father_name' => 'Bapak Contoh', 'mother_name' => 'Ibu Contoh', 'parent_phone' => '081211112222', 'entry_year' => date('Y'), 'status' => 'Aktif'],
            ],
            'fields' => [
                ['section' => 'Identitas Siswa'],
                ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:120'],
                ['name' => 'nis', 'label' => 'NIS', 'type' => 'text', 'unique' => true, 'rules' => 'nullable|string|max:30', 'hint' => 'Kosongkan untuk dibuat otomatis (tahun masuk + nomor urut).'],
                ['name' => 'nisn', 'label' => 'NISN', 'type' => 'text', 'rules' => ['nullable', 'digits_between:8,12']],
                ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => Opt::gender(), 'required' => true, 'default' => 'L', 'empty' => '— Pilih —'],
                ['name' => 'birth_place', 'label' => 'Tempat Lahir', 'type' => 'text'],
                ['name' => 'birth_date', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                ['name' => 'religion', 'label' => 'Agama', 'type' => 'select', 'options' => Opt::religions()],
                ['name' => 'photo', 'label' => 'Pas Foto', 'type' => 'image'],
                ['section' => 'Kontak & Alamat'],
                ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'span' => 2],
                ['name' => 'phone', 'label' => 'No. HP / WhatsApp', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                ['section' => 'Orang Tua / Wali'],
                ['name' => 'father_name', 'label' => 'Nama Ayah', 'type' => 'text'],
                ['name' => 'mother_name', 'label' => 'Nama Ibu', 'type' => 'text'],
                ['name' => 'guardian_name', 'label' => 'Nama Wali (jika ada)', 'type' => 'text'],
                ['name' => 'parent_phone', 'label' => 'No. HP Orang Tua', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                ['name' => 'parent_job', 'label' => 'Pekerjaan Orang Tua', 'type' => 'text'],
                ['section' => 'Data Akademik'],
                ['name' => 'major_id', 'label' => 'Jurusan', 'type' => 'select', 'relation' => [Major::class, 'name']],
                ['name' => 'classroom_id', 'label' => 'Kelas', 'type' => 'select', 'relation' => [Classroom::class, 'name'], 'scope' => fn ($q) => $q->where('is_active', true)->orderByDesc('academic_year_id')],
                ['name' => 'entry_year', 'label' => 'Tahun Masuk', 'type' => 'select', 'options' => Opt::years(10, 1), 'default' => date('Y')],
                ['name' => 'status', 'label' => 'Status Siswa', 'type' => 'select', 'options' => labels(Student::STATUSES), 'default' => 'active', 'required' => true, 'empty' => '— Pilih —'],
                ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea', 'span' => 2],
            ],
        ];
    }

    protected function stats(): array
    {
        $q = Student::query();

        return [
            ['label' => 'Siswa Aktif', 'value' => number_format((clone $q)->where('status', 'active')->count(), 0, ',', '.'), 'icon' => 'graduation-cap', 'tone' => 'emerald'],
            ['label' => 'Laki-laki', 'value' => number_format((clone $q)->where('status', 'active')->where('gender', 'L')->count(), 0, ',', '.'), 'icon' => 'user', 'tone' => 'sky'],
            ['label' => 'Perempuan', 'value' => number_format((clone $q)->where('status', 'active')->where('gender', 'P')->count(), 0, ',', '.'), 'icon' => 'user-round', 'tone' => 'pink'],
            ['label' => 'Belum Punya Kelas', 'value' => number_format((clone $q)->where('status', 'active')->whereNull('classroom_id')->count(), 0, ',', '.'), 'icon' => 'triangle-alert', 'tone' => 'amber'],
        ];
    }

    protected function prepare(array &$data, Request $request, ?Model $model): void
    {
        // Kapasitas kelas
        $classId = $data['classroom_id'] ?? null;
        if ($classId && (! $model || (int) $model->classroom_id !== (int) $classId)) {
            $class = Classroom::findOrFail($classId);
            if ($class->activeStudents()->count() >= $class->capacity) {
                throw ValidationException::withMessages(['classroom_id' => "Kelas {$class->name} sudah penuh (kapasitas {$class->capacity} siswa)."]);
            }
        }
        // NIS otomatis
        if (empty($data['nis']) && ! ($model && $model->nis)) {
            $year = $data['entry_year'] ?? date('Y');
            $data['nis'] = $year.str_pad((string) next_seq("nis-{$year}"), 4, '0', STR_PAD_LEFT);
        } elseif (empty($data['nis']) && $model) {
            unset($data['nis']);
        }
        if (empty($data['entry_year'])) {
            $data['entry_year'] = AcademicYear::current() ? (int) substr(AcademicYear::current()->name, 0, 4) : (int) date('Y');
        }
    }

    protected function showData(Model $model): array
    {
        return [
            'payments' => $model->payments()->with('type')->latest('id')->get(),
            'loans' => $model->loans()->with('book')->latest('id')->limit(10)->get(),
        ];
    }

    protected function rowActions(Model $row): array
    {
        $a = [];
        if (auth()->user()->can('documents.issue')) {
            $a[] = ['label' => 'Kartu Pelajar', 'icon' => 'id-card', 'href' => route('documents.student-card', $row->id), 'blank' => true];
        }

        return $a;
    }
}
