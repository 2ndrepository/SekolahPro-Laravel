@extends('layouts.site')
@section('title', 'Galeri Foto')
@section('meta_description', 'Galeri foto kegiatan '.setting('school_name').'.')

@section('content')
@include('site._hero', ['title' => 'Galeri Foto', 'subtitle' => 'Momen-momen terbaik dari kegiatan sekolah kami.'])
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($galleries as $g)
            <a href="{{ route('gallery.show', $g->id) }}" class="group card overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
                <div class="relative aspect-[4/3] overflow-hidden"><x-cover :src="$g->coverUrl()" icon="image" class="size-full transition duration-500 group-hover:scale-110" :alt="$g->title" />
                    <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-slate-950/70 px-2.5 py-1 text-xs font-semibold text-white backdrop-blur"><x-icon name="image" class="size-3.5" /> {{ $g->photos_count }}</span></div>
                <div class="p-5"><h2 class="font-bold text-slate-900 group-hover:text-emerald-700 dark:text-white">{{ $g->title }}</h2><p class="mt-1 text-xs text-slate-500">{{ $g->event_date ? tgl($g->event_date, 'd F Y') : '' }}</p></div>
            </a>
        @empty<div class="card sm:col-span-2 lg:col-span-3"><x-empty icon="image" title="Belum ada album" /></div>@endforelse
    </div>
    <div class="mt-8">{{ $galleries->links() }}</div>
</div>
@endsection
