@extends('layouts.site')
@section('title', $gallery->title)
@section('meta_description', $gallery->description ?: 'Album foto '.$gallery->title.' — '.setting('school_name'))
@if ($gallery->coverUrl())@section('og_image', $gallery->coverUrl())@endif

@section('content')
@include('site._hero', ['title' => $gallery->title, 'subtitle' => $gallery->description, 'crumb' => 'Galeri'])
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data="lightbox(@js($gallery->photos->map(fn ($p) => ['src' => $p->url(), 'caption' => $p->caption])->values()))" @keydown.escape.window="close()" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()">
    <a href="{{ route('gallery.index') }}" class="mb-6 inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="size-4" /> Semua album</a>
    @if ($gallery->photos->isEmpty())<div class="card"><x-empty icon="image" title="Album ini belum berisi foto" /></div>@endif
    <div class="columns-2 gap-4 space-y-4 lg:columns-3">
        @foreach ($gallery->photos as $i => $p)
            <button type="button" @click="show({{ $i }})" class="group relative block w-full overflow-hidden rounded-2xl">
                <img src="{{ $p->url() }}" alt="{{ $p->caption ?: $gallery->title }}" loading="lazy" class="w-full transition duration-500 group-hover:scale-105">
                @if ($p->caption)<span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 to-transparent p-3 text-left text-xs font-medium text-white opacity-0 transition group-hover:opacity-100">{{ $p->caption }}</span>@endif
            </button>
        @endforeach
    </div>

    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[90] flex items-center justify-center bg-slate-950/95 p-4" @click.self="close()">
        <button type="button" class="absolute top-4 right-4 flex size-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20" @click="close()" aria-label="Tutup"><x-icon name="x" class="size-6" /></button>
        <button type="button" class="absolute left-3 flex size-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20" @click="prev()" aria-label="Sebelumnya"><x-icon name="chevron-left" class="size-6" /></button>
        <figure class="max-h-full max-w-5xl"><img :src="items[i]?.src" class="max-h-[80vh] rounded-xl object-contain" alt=""><figcaption class="mt-3 text-center text-sm text-white/80" x-text="items[i]?.caption"></figcaption></figure>
        <button type="button" class="absolute right-3 flex size-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20" @click="next()" aria-label="Berikutnya"><x-icon name="chevron-right" class="size-6" /></button>
    </div>
</div>
@endsection
