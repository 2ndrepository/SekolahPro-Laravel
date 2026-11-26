@extends('layouts.site')
@section('title', 'Pencarian')

@section('content')
@include('site._hero', ['title' => 'Pencarian', 'subtitle' => $q ? 'Hasil untuk "'.$q.'"' : 'Cari berita, halaman, agenda, unduhan, dan buku.'])
<div class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
    <form class="card mb-8 flex gap-3 p-4"><input name="q" value="{{ $q }}" class="input" placeholder="Ketik kata kunci (minimal 2 huruf)…" autofocus><button class="btn btn-primary"><x-icon name="search" class="size-4" /> Cari</button></form>
    @if ($q)
        <p class="mb-4 text-sm text-slate-500">{{ $results->count() }} hasil ditemukan</p>
        <div class="space-y-3">
            @forelse ($results as $r)
                <a href="{{ $r['url'] }}" class="card flex gap-4 p-4 transition hover:shadow-lg"><span class="tone-emerald tile size-11 shrink-0 rounded-xl"><x-icon :name="$r['icon']" class="size-5" /></span>
                    <div class="min-w-0"><x-badge tone="slate">{{ $r['type'] }}</x-badge><p class="mt-1 font-bold text-slate-900 dark:text-white">{{ $r['title'] }}</p><p class="line-clamp-2 text-sm text-slate-500">{{ $r['text'] }}</p></div></a>
            @empty<div class="card"><x-empty icon="search" title="Tidak ada hasil" text="Coba kata kunci lain." /></div>@endforelse
        </div>
    @endif
</div>
@endsection
