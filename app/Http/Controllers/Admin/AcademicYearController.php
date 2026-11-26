<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AcademicYearController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => AcademicYear::class, 'route' => 'years', 'perm' => 'academic',
            'title' => 'Tahun Ajaran', 'singular' => 'tahun ajaran', 'icon' => 'calendar-days',
            'subtitle' => 'Atur periode tahun ajaran. Hanya satu tahun ajaran yang dapat aktif pada satu waktu.',
            'search' => ['name'], 'orderBy' => ['start_date', 'desc'], 'withCount' => ['classrooms', 'applicants'],
            'guard' => ['classrooms' => 'data kelas', 'applicants' => 'data pendaftar PPDB', 'batches' => 'gelombang PPDB'],
            'export' => false,
            'columns' => [
                ['key' => 'name', 'label' => 'Tahun Ajaran', 'type' => 'title', 'sub' => fn ($r) => tgl($r->start_date).' – '.tgl($r->end_date)],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool', 'labels' => ['Aktif', 'Tidak aktif']],
                ['key' => 'classrooms_count', 'label' => 'Kelas', 'type' => 'number'],
                ['key' => 'applicants_count', 'label' => 'Pendaftar PPDB', 'type' => 'number'],
                ['key' => 'notes', 'label' => 'Catatan'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Tahun Ajaran', 'type' => 'text', 'rules' => ['required', 'regex:/^\d{4}\/\d{4}$/'], 'unique' => true, 'placeholder' => '2026/2027', 'hint' => 'Format: 2026/2027'],
                ['name' => 'is_active', 'label' => 'Jadikan tahun ajaran aktif', 'type' => 'checkbox'],
                ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date', 'required' => true],
                ['name' => 'end_date', 'label' => 'Tanggal Selesai', 'type' => 'date', 'rules' => ['required', 'date', 'after:start_date']],
                ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea', 'span' => 2, 'rules' => 'nullable|string|max:300'],
            ],
        ];
    }

    protected function saved(Model $model, Request $request, bool $created): void
    {
        if ($model->is_active) {
            AcademicYear::where('id', '!=', $model->id)->where('is_active', true)->update(['is_active' => false]);
        }
    }

    protected function cannotDelete(Model $model): ?string
    {
        return $model->is_active ? 'Tahun ajaran yang sedang aktif tidak dapat dihapus. Aktifkan tahun ajaran lain terlebih dahulu.' : null;
    }
}
