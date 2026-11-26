@extends('layouts.app')
@section('title', 'Data Pendaftar PPDB')

@section('content')
@php
    $sortUrl = fn ($col) => request()->fullUrlWithQuery(['sort' => $col, 'dir' => ($sort === $col && $dir === 'desc') ? 'asc' : 'desc']);
    $hasFilter = $q || request()->hasAny(['status', 'track_id', 'major_id', 'batch_id', 'year']);
@endphp
<x-page-header title="Data Pendaftar PPDB" subtitle="Seluruh calon peserta didik yang mendaftar secara online beserta status verifikasi dan seleksinya.">
    <x-slot:actions>
        <a href="{{ route('applicants.export', request()->query()) }}" class="btn btn-secondary"><x-icon name="download" class="size-4" /> Ekspor CSV</a>
    </x-slot:actions>
</x-page-header>

{{-- Ringkasan status (klik untuk menyaring) --}}
<div class="mb-6 flex flex-wrap gap-2">
    <a href="{{ route('applicants.index', request()->except('status', 'page')) }}" class="badge {{ ! request('status') ? 'ring-2 ring-emerald-500' : '' }} tone-emerald !px-3 !py-1.5">Semua <b class="ml-1">{{ $total }}</b></a>
    @foreach (\App\Models\Applicant::STATUSES as $key => [$label, $tone])
        <a href="{{ route('applicants.index', array_merge(request()->except('page'), ['status' => $key])) }}" class="badge tone-{{ $tone }} !px-3 !py-1.5 {{ request('status') === $key ? 'ring-2 ring-offset-1 ring-slate-400' : '' }}">{{ $label }} <b class="ml-1">{{ $statusCounts[$key] ?? 0 }}</b></a>
    @endforeach
</div>

<div class="card">
    <form method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 xl:flex-row xl:items-center dark:border-white/[0.06]">
        @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <div class="relative min-w-0 flex-1">
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ $q }}" placeholder="Cari nama, no. pendaftaran, NISN, asal sekolah…" class="input pl-10">
        </div>
        <select name="year" class="input xl:w-40" onchange="this.form.submit()"><option value="">Semua TA</option>@foreach ($years as $id => $n)<option value="{{ $id }}" @selected(request('year') == $id)>{{ $n }}</option>@endforeach</select>
        <select name="batch_id" class="input xl:w-44" onchange="this.form.submit()"><option value="">Semua Gelombang</option>@foreach ($batches as $id => $n)<option value="{{ $id }}" @selected(request('batch_id') == $id)>{{ $n }}</option>@endforeach</select>
        <select name="track_id" class="input xl:w-44" onchange="this.form.submit()"><option value="">Semua Jalur</option>@foreach ($tracks as $id => $n)<option value="{{ $id }}" @selected(request('track_id') == $id)>{{ $n }}</option>@endforeach</select>
        <select name="major_id" class="input xl:w-44" onchange="this.form.submit()"><option value="">Semua Jurusan</option>@foreach ($majors as $id => $n)<option value="{{ $id }}" @selected(request('major_id') == $id)>{{ $n }}</option>@endforeach</select>
        <button class="btn btn-secondary">Cari</button>
        @if ($hasFilter)<a href="{{ route('applicants.index') }}" class="btn btn-ghost">Reset</a>@endif
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr>
                <th><a href="{{ $sortUrl('full_name') }}" class="inline-flex items-center gap-1 hover:text-emerald-600">Pendaftar <x-icon name="arrow-up-down" class="size-3 opacity-50" /></a></th>
                <th>Asal Sekolah</th><th>Jalur / Jurusan</th>
                <th class="num"><a href="{{ $sortUrl('final_score') }}" class="inline-flex items-center gap-1 hover:text-emerald-600">Nilai Akhir <x-icon name="arrow-up-down" class="size-3 opacity-50" /></a></th>
                <th>Status</th><th><a href="{{ $sortUrl('submitted_at') }}" class="inline-flex items-center gap-1 hover:text-emerald-600">Dikirim <x-icon name="arrow-up-down" class="size-3 opacity-50" /></a></th>
                <th class="w-16 text-right">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse ($items as $a)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            @if ($a->photoUrl())<img src="{{ $a->photoUrl() }}" class="size-10 shrink-0 rounded-full object-cover ring-1 ring-slate-200" alt="">
                            @else<span class="tone-emerald tile size-10 rounded-full text-xs font-bold">{{ $a->initials() }}</span>@endif
                            <div class="min-w-0">
                                <a href="{{ route('applicants.show', $a->id) }}" class="block truncate font-semibold text-slate-900 hover:text-emerald-600 dark:text-white">{{ $a->full_name }}</a>
                                <p class="font-mono text-xs text-slate-500">{{ $a->registration_no ?: 'Belum terdaftar (draft)' }}</p>
                            </div>
                        </div>
                    </td>
                    <td><p class="max-w-[14rem] truncate">{{ $a->school_origin ?: '—' }}</p><p class="text-xs text-slate-500">Rapor {{ $a->avg_score ?? '—' }}</p></td>
                    <td><p class="text-slate-700 dark:text-slate-200">{{ $a->track?->name ?? '—' }}</p><p class="text-xs text-slate-500">{{ $a->major?->name ?? '—' }}</p></td>
                    <td class="num font-semibold text-slate-800 dark:text-slate-100">{{ $a->final_score ?? '—' }}@if ($a->rank)<span class="block text-[11px] font-normal text-slate-500">Peringkat {{ $a->rank }}</span>@endif</td>
                    <td><x-badge :tone="$a->statusTone()" dot>{{ $a->statusLabel() }}</x-badge></td>
                    <td class="whitespace-nowrap text-slate-500">{{ $a->submitted_at ? tgl($a->submitted_at, 'd M Y H:i') : '—' }}</td>
                    <td class="text-right"><a href="{{ route('applicants.show', $a->id) }}" class="btn-icon" title="Detail"><x-icon name="eye" class="size-4" /></a></td>
                </tr>
            @empty
                <tr><td colspan="7"><x-empty icon="users" :title="$hasFilter ? 'Pendaftar tidak ditemukan' : 'Belum ada pendaftar'" :text="$hasFilter ? 'Coba ubah kata kunci atau filter.' : 'Pendaftar akan muncul di sini setelah calon siswa membuat akun dan mengisi formulir.'" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
