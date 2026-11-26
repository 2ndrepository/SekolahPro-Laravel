@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<x-page-header title="Laporan" subtitle="Pilih laporan, atur filter, lalu lihat di layar atau ekspor ke PDF ber-kop sekolah / CSV (Excel)." />
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($reports as $key => [$title, $desc, $icon, $tone])
        <a href="{{ route('reports.show', $key) }}" class="tone-{{ $tone }} card group relative overflow-hidden p-6 transition hover:-translate-y-1 hover:shadow-xl">
            <div class="pointer-events-none absolute -top-8 -right-8 size-32 rounded-full opacity-15 blur-2xl transition group-hover:opacity-35" style="background: var(--tone-solid)"></div>
            <span class="tile tile-solid size-12 rounded-2xl"><x-icon :name="$icon" class="size-6" /></span>
            <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ $title }}</h3>
            <p class="mt-1 text-sm text-slate-500">{{ $desc }}</p>
            <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold" style="color: var(--tone-text)">Buka laporan <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" /></span>
        </a>
    @endforeach
</div>
@endsection
