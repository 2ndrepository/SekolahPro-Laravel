@extends('layouts.app')
@section('title', $item->name)

@section('content')
@php $row = fn ($l, $v) => '<div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">'.e($l).'</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">'.(($v !== null && $v !== '') ? e($v) : '—').'</dd></div>'; @endphp
<x-page-header :title="$item->name" :subtitle="'NIS '.$item->nis.' · '.($item->classroom?->name ?? 'Belum ada kelas')" :back="route('students.index')">
    <x-slot:actions>
        <x-badge :tone="$item->statusTone()" dot class="!px-3 !py-1.5 !text-sm">{{ $item->statusLabel() }}</x-badge>
        @can('documents.issue')<a href="{{ route('documents.student-card', $item->id) }}" target="_blank" class="btn btn-secondary"><x-icon name="id-card" class="size-4" /> Kartu Pelajar</a>@endcan
        @if ($canManage)<a href="{{ route('students.edit', $item->id) }}" class="btn btn-primary"><x-icon name="pencil" class="size-4" /> Ubah</a>@endif
    </x-slot:actions>
</x-page-header>

<div class="grid gap-6 lg:grid-cols-3" x-data="{ tab: 'bio' }">
    <div class="card card-pad h-fit text-center">
        @if ($item->photoUrl())<img src="{{ $item->photoUrl() }}" class="mx-auto size-32 rounded-2xl object-cover ring-4 ring-emerald-100 dark:ring-emerald-500/20" alt="">@else<span class="tone-emerald tile tile-solid mx-auto size-32 rounded-2xl text-4xl font-bold">{{ $item->initials() }}</span>@endif
        <h2 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">{{ $item->name }}</h2>
        <p class="text-sm text-slate-500">{{ $item->major?->name ?? 'Tanpa jurusan' }}</p>
        <div class="mx-auto mt-4 w-44">{!! \App\Support\Barcode::svg($item->nis ?: '0', 30, 1.2, true) !!}</div>
        <dl class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-left text-sm dark:border-white/[0.06]">
            <div class="flex justify-between"><dt class="text-slate-500">Angkatan</dt><dd class="font-semibold">{{ $item->entry_year }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Jenis Kelamin</dt><dd class="font-semibold">{{ gender_label($item->gender) }}</dd></div>
            @if ($item->phone)<div class="flex justify-between"><dt class="text-slate-500">HP</dt><dd class="font-semibold">{{ $item->phone }}</dd></div>@endif
        </dl>
        @if ($item->parent_phone)<a href="{{ wa_link($item->parent_phone, 'Yth. orang tua/wali '.$item->name.', kami dari '.setting('school_name').'.') }}" target="_blank" class="btn btn-secondary mt-4 w-full"><x-icon name="phone" class="size-4" /> WhatsApp Orang Tua</a>@endif
    </div>

    <div class="space-y-4 lg:col-span-2">
        <div class="inline-flex rounded-xl bg-slate-200/60 p-1 dark:bg-white/[0.06]">
            @foreach (['bio' => 'Biodata', 'pay' => 'Pembayaran', 'lib' => 'Perpustakaan'] as $k => $l)<button type="button" @click="tab = '{{ $k }}'" class="rounded-lg px-4 py-1.5 text-sm font-semibold transition" :class="tab === '{{ $k }}' ? 'bg-white text-slate-900 shadow dark:bg-white/10 dark:text-white' : 'text-slate-500'">{{ $l }}</button>@endforeach
        </div>

        <div x-show="tab === 'bio'" class="space-y-6">
            <div class="card card-pad"><h3 class="card-title mb-4">Data Pribadi</h3>
                <dl class="grid gap-4 sm:grid-cols-2">{!! $row('NISN', $item->nisn) !!}{!! $row('Agama', $item->religion) !!}{!! $row('Tempat Lahir', $item->birth_place) !!}{!! $row('Tanggal Lahir', $item->birth_date ? tgl($item->birth_date, 'd F Y') : null) !!}{!! $row('Email', $item->email) !!}
                    <div class="sm:col-span-2">{!! $row('Alamat', $item->address) !!}</div></dl></div>
            <div class="card card-pad"><h3 class="card-title mb-4">Orang Tua / Wali</h3>
                <dl class="grid gap-4 sm:grid-cols-2">{!! $row('Nama Ayah', $item->father_name) !!}{!! $row('Nama Ibu', $item->mother_name) !!}{!! $row('Wali', $item->guardian_name) !!}{!! $row('Pekerjaan', $item->parent_job) !!}{!! $row('HP Orang Tua', $item->parent_phone) !!}</dl></div>
            @if ($item->notes)<div class="card card-pad"><h3 class="card-title mb-2">Catatan</h3><p class="text-sm text-slate-600 dark:text-slate-300">{{ $item->notes }}</p></div>@endif
        </div>

        <div x-show="tab === 'pay'" x-cloak class="card">
            <div class="table-wrap"><table class="table"><thead><tr><th>Tagihan</th><th class="num">Nominal</th><th>Status</th><th class="w-12"></th></tr></thead><tbody>
                @forelse ($payments as $p)<tr><td><p class="font-medium">{{ $p->type?->name }}</p><p class="font-mono text-xs text-slate-500">{{ $p->invoice_no }}</p></td><td class="num font-semibold">{{ rupiah($p->amount) }}</td><td><x-badge :tone="$p->statusTone()" dot>{{ $p->statusLabel() }}</x-badge></td>
                    <td class="text-right">@can('payments.view')<a href="{{ route('payments.show', $p->id) }}" class="btn-icon"><x-icon name="eye" class="size-4" /></a>@endcan</td></tr>
                @empty<tr><td colspan="4"><x-empty icon="wallet" title="Belum ada tagihan" /></td></tr>@endforelse</tbody></table></div>
        </div>

        <div x-show="tab === 'lib'" x-cloak class="card">
            <div class="table-wrap"><table class="table"><thead><tr><th>Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead><tbody>
                @forelse ($loans as $l)<tr><td class="font-medium">{{ $l->book?->title }}</td><td>{{ tgl($l->loan_date) }}</td><td>{{ tgl($l->due_date) }}</td><td><x-badge :tone="$l->statusTone()" dot>{{ $l->statusLabel() }}</x-badge></td></tr>
                @empty<tr><td colspan="4"><x-empty icon="library" title="Belum pernah meminjam buku" /></td></tr>@endforelse</tbody></table></div>
        </div>
    </div>
</div>
@endsection
