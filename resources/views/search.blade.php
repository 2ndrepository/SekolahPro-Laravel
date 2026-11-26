@extends('layouts.app')
@section('title', 'Pencarian')

@section('content')
<x-page-header title="Pencarian" :subtitle="$q ? 'Hasil untuk &quot;'.e($q).'&quot;' : 'Cari siswa, guru, pendaftar, pembayaran, buku, arsip, dan pengaduan.'" />
<form method="GET" class="card mb-6 flex gap-3 p-4"><input name="q" value="{{ $q }}" class="input" placeholder="Ketik minimal 2 huruf…" autofocus><button class="btn btn-primary"><x-icon name="search" class="size-4" /> Cari</button></form>

@if ($q && $groups->isEmpty())<div class="card"><x-empty icon="search" title="Tidak ada hasil" text="Coba kata kunci lain atau periksa ejaan." /></div>@endif
<div class="grid gap-6 lg:grid-cols-2">
    @foreach ($groups as $label => $g)
        <div class="card">
            <div class="flex items-center gap-3 border-b border-slate-100 p-4 dark:border-white/[0.06]"><span class="tone-emerald tile size-9"><x-icon :name="$g['icon']" class="size-4" /></span><h3 class="card-title">{{ $label }}</h3><span class="ml-auto text-xs text-slate-400">{{ $g['items']->count() }}</span></div>
            <ul class="divide-y divide-slate-100 dark:divide-white/[0.06]">
                @foreach ($g['items'] as $i)<li><a href="{{ $i['url'] }}" class="block px-4 py-3 transition hover:bg-emerald-50/50 dark:hover:bg-white/5"><p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $i['title'] }}</p><p class="text-xs text-slate-500">{{ $i['sub'] }}</p></a></li>@endforeach
            </ul>
        </div>
    @endforeach
</div>
@endsection
