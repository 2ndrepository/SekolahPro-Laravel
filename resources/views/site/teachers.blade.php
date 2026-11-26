@extends('layouts.site')
@section('title', 'Guru & Staf')
@section('meta_description', 'Daftar guru dan tenaga kependidikan '.setting('school_name').'.')

@section('content')
@include('site._hero', ['title' => 'Guru & Staf', 'subtitle' => 'Pendidik dan tenaga kependidikan yang berdedikasi mendampingi peserta didik.'])
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <form class="mx-auto mb-10 flex max-w-xl gap-2"><input name="q" value="{{ $q }}" class="input" placeholder="Cari nama atau mata pelajaran…"><button class="btn btn-primary"><x-icon name="search" class="size-4" /> Cari</button></form>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($teachers as $t)
            <div class="card group overflow-hidden text-center transition hover:-translate-y-1 hover:shadow-xl">
                <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-emerald-100 to-teal-100 dark:from-emerald-500/20 dark:to-teal-500/10">
                    @if ($t->photoUrl())<img src="{{ $t->photoUrl() }}" alt="{{ $t->name }}" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
                    @else<span class="flex size-full items-center justify-center text-6xl font-extrabold text-emerald-600/60">{{ $t->initials() }}</span>@endif
                </div>
                <div class="p-5"><h2 class="font-bold text-slate-900 dark:text-white">{{ $t->name }}</h2><p class="mt-1 text-sm font-medium text-emerald-700 dark:text-emerald-400">{{ $t->position }}</p>@if ($t->subject)<p class="text-xs text-slate-500">{{ $t->subject }}</p>@endif
                    @if ($t->bio)<p class="mt-2 line-clamp-2 text-xs text-slate-500">{{ $t->bio }}</p>@endif</div>
            </div>
        @empty<div class="card sm:col-span-2 lg:col-span-4"><x-empty icon="users" title="Data tidak ditemukan" /></div>@endforelse
    </div>
</div>
@endsection
