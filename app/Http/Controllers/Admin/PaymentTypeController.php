<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\PaymentType;
use Illuminate\Database\Eloquent\Model;

class PaymentTypeController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => PaymentType::class, 'route' => 'payment-types', 'perm' => 'payments',
            'title' => 'Jenis Pembayaran', 'singular' => 'jenis pembayaran', 'icon' => 'receipt', 'width' => 'max-w-xl',
            'subtitle' => 'Master jenis tagihan. Biaya pendaftaran & daftar ulang PPDB mengikuti nominal pada gelombang pendaftaran.',
            'search' => ['name', 'code'], 'orderBy' => ['name', 'asc'], 'withCount' => ['payments'], 'export' => false,
            'guard' => ['payments' => 'data pembayaran'],
            'columns' => [
                ['key' => 'name', 'label' => 'Jenis Pembayaran', 'type' => 'title', 'sub' => 'description'],
                ['key' => 'code', 'label' => 'Kode', 'type' => 'code'],
                ['key' => 'kind', 'label' => 'Kategori', 'type' => 'badge', 'badges' => ['registration' => ['Pendaftaran PPDB', 'sky'], 'reregistration' => ['Daftar Ulang', 'teal'], 'tuition' => ['SPP / Iuran', 'indigo'], 'other' => ['Lainnya', 'slate']]],
                ['key' => 'amount', 'label' => 'Nominal Standar', 'type' => 'money'],
                ['key' => 'payments_count', 'label' => 'Tagihan', 'type' => 'number'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Pembayaran', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:100', 'span' => 2],
                ['name' => 'code', 'label' => 'Kode', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'alpha_dash', 'max:20'], 'placeholder' => 'SPP'],
                ['name' => 'kind', 'label' => 'Kategori', 'type' => 'select', 'options' => PaymentType::KINDS, 'required' => true, 'default' => 'other'],
                ['name' => 'amount', 'label' => 'Nominal Standar (Rp)', 'type' => 'number', 'required' => true, 'default' => 0],
                ['name' => 'description', 'label' => 'Keterangan', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'span' => 2],
                ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }

    protected function cannotDelete(Model $model): ?string
    {
        return in_array($model->kind, ['registration', 'reregistration'], true) ? 'Jenis pembayaran bawaan PPDB tidak dapat dihapus (nonaktifkan bila tidak dipakai).' : null;
    }
}
