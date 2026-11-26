<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\CrudController;
use App\Models\BankAccount;

class BankAccountController extends CrudController
{
    protected function cfg(): array
    {
        return [
            'model' => BankAccount::class, 'route' => 'bank-accounts', 'perm' => 'payments',
            'title' => 'Rekening Bank Sekolah', 'singular' => 'rekening', 'icon' => 'landmark', 'width' => 'max-w-lg',
            'subtitle' => 'Rekening tujuan transfer yang ditampilkan kepada pendaftar/pembayar (pembayaran manual, tanpa payment gateway).',
            'search' => ['bank_name', 'account_number', 'account_holder'], 'orderBy' => ['bank_name', 'asc'], 'export' => false,
            'columns' => [
                ['key' => 'bank_name', 'label' => 'Bank', 'type' => 'title', 'sub' => 'branch'],
                ['key' => 'account_number', 'label' => 'No. Rekening', 'type' => 'code'],
                ['key' => 'account_holder', 'label' => 'Atas Nama'],
                ['key' => 'is_active', 'label' => 'Status', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'bank_name', 'label' => 'Nama Bank', 'type' => 'text', 'required' => true, 'placeholder' => 'Bank Nusantara', 'rules' => 'required|string|max:60'],
                ['name' => 'account_number', 'label' => 'Nomor Rekening', 'type' => 'text', 'required' => true, 'rules' => ['required', 'regex:/^[0-9\- ]{5,40}$/']],
                ['name' => 'account_holder', 'label' => 'Atas Nama', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:120'],
                ['name' => 'branch', 'label' => 'Cabang', 'type' => 'text', 'rules' => 'nullable|string|max:80'],
                ['name' => 'is_active', 'label' => 'Tampilkan kepada pembayar', 'type' => 'checkbox', 'default' => true],
            ],
        ];
    }
}
