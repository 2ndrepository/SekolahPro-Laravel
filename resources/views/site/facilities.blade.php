@extends('layouts.site')
@section('title', 'Fasilitas Sekolah')
@section('meta_description', 'Fasilitas dan sarana prasarana '.setting('school_name').'.')

@section('content')
@include('site._hero', ['title' => 'Fasilitas Sekolah', 'subtitle' => 'Sarana dan prasarana yang menunjang proses belajar yang nyaman.'])
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($facilities as $f)
            <div class="card group overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
                <x-cover :src="$f->imageUrl()" :icon="$f->icon" class="aspect-[16/10] w-full transition duration-500 group-hover:scale-105" :alt="$f->name" />
                <div class="relative bg-white p-6 dark:bg-[#0e1816]"><h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $f->name }}</h2><p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $f->description }}</p></div>
            </div>
        @empty<div class="card sm:col-span-2 lg:col-span-3"><x-empty icon="building-2" title="Belum ada data fasilitas" /></div>@endforelse
    </div>
</div>
@endsection
