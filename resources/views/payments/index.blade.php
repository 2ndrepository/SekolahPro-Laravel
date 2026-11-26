@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
@php $hasFilter = request()->hasAny(['q', 'status', 'type', 'payer', 'from', 'to']); @endphp
<div x-data="{ modal: {{ $errors->any() && old('payer') ? 'true' : 'false' }}, payer: '{{ old('payer', 'applicant') }}', typeAmounts: @js($types->pluck('amount', 'id')), type: '{{ old('payment_type_id') }}', amount: '{{ old('amount') }}',
    setType() { this.amount = this.typeAmounts[this.type] > 0 ? Math.round(this.typeAmounts[this.type]) : ''; } }">
<x-page-header title="Pembayaran" subtitle="Tagihan & pembayaran manual (transfer bank / tunai). Bukti bayar diverifikasi bendahara — tanpa payment gateway.">
    <x-slot:actions>
        <a href="{{ route('reports.show', ['report' => 'payments']) }}" class="btn btn-secondary"><x-icon name="chart-column" class="size-4" /> Laporan</a>
        @if ($canManage)<button type="button" class="btn btn-primary" @click="modal = true"><x-icon name="plus" class="size-4" /> Buat Tagihan</button>@endif
    </x-slot:actions>
</x-page-header>

<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <x-stat label="Diterima Bulan Ini" :value="rupiah($stats['received_month'])" icon="wallet" tone="emerald" />
    <x-stat label="Total Diterima" :value="rupiah($stats['received_total'])" icon="landmark" tone="teal" />
    <x-stat label="Menunggu Verifikasi" :value="$stats['pending']" icon="clock" tone="sky" hint="bukti bayar baru" :href="route('payments.index', ['status' => 'pending'])" />
    <x-stat label="Belum Dibayar" :value="rupiah($stats['unpaid'])" icon="triangle-alert" tone="amber" :hint="$stats['unpaid_count'].' tagihan'" :href="route('payments.index', ['status' => 'unpaid'])" />
</div>

<div class="card">
    <form method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 xl:flex-row xl:items-center dark:border-white/[0.06]">
        <div class="relative min-w-0 flex-1"><x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ request('q') }}" placeholder="Cari no. tagihan, kuitansi, nama pembayar…" class="input pl-10"></div>
        <select name="status" class="input xl:w-48" onchange="this.form.submit()"><option value="">Semua Status</option>@foreach (\App\Models\Payment::STATUSES as $k => [$l])<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select>
        <select name="type" class="input xl:w-48" onchange="this.form.submit()"><option value="">Semua Jenis</option>@foreach ($types as $t)<option value="{{ $t->id }}" @selected(request('type') == $t->id)>{{ $t->name }}</option>@endforeach</select>
        <select name="payer" class="input xl:w-40" onchange="this.form.submit()"><option value="">Semua Pembayar</option><option value="applicant" @selected(request('payer') === 'applicant')>Pendaftar</option><option value="student" @selected(request('payer') === 'student')>Siswa</option></select>
        <input type="date" name="from" value="{{ request('from') }}" class="input xl:w-40" title="Dari tanggal" onchange="this.form.submit()">
        <input type="date" name="to" value="{{ request('to') }}" class="input xl:w-40" title="Sampai tanggal" onchange="this.form.submit()">
        <button class="btn btn-secondary">Cari</button>
        @if ($hasFilter)<a href="{{ route('payments.index') }}" class="btn btn-ghost">Reset</a>@endif
    </form>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Tagihan</th><th>Pembayar</th><th class="num">Nominal</th><th>Status</th><th>Tanggal</th><th class="w-16 text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($items as $p)
                <tr>
                    <td><a href="{{ route('payments.show', $p->id) }}" class="font-semibold text-slate-900 hover:text-emerald-600 dark:text-white">{{ $p->type?->name }}</a><p class="font-mono text-xs text-slate-500">{{ $p->invoice_no }}</p></td>
                    <td><p class="text-slate-800 dark:text-slate-100">{{ $p->payerName() }}</p><p class="text-xs text-slate-500">{{ $p->payerRef() }}</p></td>
                    <td class="num font-semibold text-slate-900 dark:text-white">{{ rupiah($p->amount) }}</td>
                    <td><x-badge :tone="$p->statusTone()" dot>{{ $p->statusLabel() }}</x-badge></td>
                    <td class="whitespace-nowrap text-slate-500">{{ tgl($p->paid_at ?? $p->created_at, 'd M Y') }}</td>
                    <td class="text-right"><a href="{{ route('payments.show', $p->id) }}" class="btn-icon"><x-icon name="eye" class="size-4" /></a></td>
                </tr>
            @empty
                <tr><td colspan="6"><x-empty icon="wallet" :title="$hasFilter ? 'Pembayaran tidak ditemukan' : 'Belum ada pembayaran'" text="Tagihan pendaftaran dibuat otomatis saat pendaftar mengirim formulir; tagihan lain dapat dibuat manual." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>

@if ($canManage)
<x-modal show="modal" width="max-w-lg" title="Buat Tagihan Manual">
    <form method="POST" action="{{ route('payments.store') }}" class="space-y-4">@csrf
        <div class="grid grid-cols-2 gap-2">
            @foreach (['applicant' => 'Pendaftar PPDB', 'student' => 'Siswa'] as $k => $l)
                <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl p-3 text-sm font-semibold ring-1 ring-slate-200 dark:ring-white/10" :class="payer === '{{ $k }}' ? 'bg-emerald-50 ring-2 !ring-emerald-500 text-emerald-700 dark:bg-emerald-500/10' : ''">
                    <input type="radio" name="payer" value="{{ $k }}" x-model="payer" class="sr-only"> {{ $l }}</label>
            @endforeach
        </div>
        <div x-show="payer === 'applicant'"><label class="label">Pendaftar</label>
            <select name="applicant_id" class="input"><option value="">— Pilih pendaftar —</option>@foreach ($applicants as $a)<option value="{{ $a->id }}" @selected(old('applicant_id') == $a->id)>{{ $a->full_name }} ({{ $a->registration_no }})</option>@endforeach</select>
            @error('applicant_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div x-show="payer === 'student'" x-cloak><label class="label">Siswa</label>
            <select name="student_id" class="input"><option value="">— Pilih siswa —</option>@foreach ($students as $s)<option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->name }} ({{ $s->nis }})</option>@endforeach</select>
            @error('student_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div><label class="label">Jenis Pembayaran</label>
            <select name="payment_type_id" class="input" x-model="type" @change="setType()"><option value="">— Pilih jenis —</option>@foreach ($types->where('is_active', true) as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select>
            @error('payment_type_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="label">Nominal (Rp)</label><input type="number" name="amount" x-model="amount" min="1" class="input" placeholder="Sesuai jenis">@error('amount')<p class="error-text">{{ $message }}</p>@enderror</div>
            <div><label class="label">Jatuh Tempo</label><input type="date" name="due_date" class="input" value="{{ old('due_date') }}"></div>
        </div>
        <div><label class="label">Keterangan</label><input name="description" class="input" value="{{ old('description') }}" placeholder="Contoh: SPP November 2026"></div>
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-secondary" @click="modal = false">Batal</button><button class="btn btn-primary">Buat Tagihan</button></div>
    </form>
</x-modal>
@endif
</div>
@endsection
