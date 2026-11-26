<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\AcademicYear;
use App\Models\PpdbBatch;
use Illuminate\Database\Eloquent\Model;

class PpdbBatchController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => PpdbBatch::class, 'route' => 'batches', 'perm' => 'ppdb', 'manage' => 'ppdb.settings',
            'title' => 'Gelombang Pendaftaran', 'singular' => 'gelombang', 'icon' => 'calendar-range', 'width' => 'max-w-3xl',
            'subtitle' => 'Jadwal pendaftaran, pengumuman, daftar ulang, serta biaya pendaftaran PPDB per gelombang.',
            'search' => ['name'], 'with' => ['year'], 'withCount' => ['applicants'], 'orderBy' => ['start_date', 'desc'],
            'guard' => ['applicants' => 'data pendaftar'], 'export' => false,
            'filters' => [['name' => 'academic_year_id', 'label' => 'Semua Tahun Ajaran', 'relation' => [AcademicYear::class, 'name']]],
            'columns' => [
                ['key' => 'name', 'label' => 'Gelombang', 'type' => 'title', 'sub' => fn ($r) => 'TA '.$r->year?->name],
                ['key' => 'period', 'label' => 'Pendaftaran', 'value' => fn ($r) => tgl($r->start_date).' – '.tgl($r->end_date), 'wrap' => true],
                ['key' => 'announcement_date', 'label' => 'Pengumuman', 'type' => 'date'],
                ['key' => 'registration_fee', 'label' => 'Biaya Daftar', 'type' => 'money', 'sub' => fn ($r) => 'Daftar ulang '.rupiah($r->reregistration_fee)],
                ['key' => 'applicants_count', 'label' => 'Pendaftar', 'type' => 'number'],
                ['key' => 'phase', 'label' => 'Fase', 'value' => fn ($r) => $r->phase(), 'type' => 'badge', 'badges' => ['Dibuka' => ['Dibuka', 'emerald'], 'Belum dibuka' => ['Belum dibuka', 'sky'], 'Ditutup' => ['Ditutup', 'slate'], 'Dijeda' => ['Dijeda', 'amber'], 'Nonaktif' => ['Nonaktif', 'slate']]],
            ],
            'fields' => [
                ['name' => 'academic_year_id', 'label' => 'Tahun Ajaran', 'type' => 'select', 'relation' => [AcademicYear::class, 'name'], 'order' => 'name', 'required' => true, 'default' => (string) AcademicYear::current()?->id],
                ['name' => 'name', 'label' => 'Nama Gelombang', 'type' => 'text', 'required' => true, 'placeholder' => 'Gelombang 1', 'rules' => 'required|string|max:80'],
                ['section' => 'Jadwal'],
                ['name' => 'start_date', 'label' => 'Pendaftaran Dibuka', 'type' => 'date', 'required' => true],
                ['name' => 'end_date', 'label' => 'Pendaftaran Ditutup', 'type' => 'date', 'rules' => ['required', 'date', 'after_or_equal:start_date']],
                ['name' => 'announcement_date', 'label' => 'Tanggal Pengumuman', 'type' => 'date', 'rules' => ['nullable', 'date', 'after_or_equal:end_date']],
                ['name' => 'reregistration_start', 'label' => 'Daftar Ulang Mulai', 'type' => 'date', 'rules' => ['nullable', 'date']],
                ['name' => 'reregistration_end', 'label' => 'Daftar Ulang Berakhir', 'type' => 'date', 'rules' => ['nullable', 'date', 'after_or_equal:reregistration_start']],
                ['section' => 'Biaya'],
                ['name' => 'registration_fee', 'label' => 'Biaya Pendaftaran (Rp)', 'type' => 'number', 'required' => true, 'default' => 0, 'hint' => 'Isi 0 jika pendaftaran gratis.'],
                ['name' => 'reregistration_fee', 'label' => 'Biaya Daftar Ulang (Rp)', 'type' => 'number', 'required' => true, 'default' => 0],
                ['name' => 'is_active', 'label' => 'Gelombang aktif', 'type' => 'checkbox', 'default' => true],
                ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea', 'span' => 2],
            ],
        ];
    }

    protected function cannotDelete(Model $model): ?string
    {
        return null;
    }
}
