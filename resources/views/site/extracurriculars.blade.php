@extends('layouts.site')
@section('title', 'Ekstrakurikuler')
@section('meta_description', 'Daftar kegiatan ekstrakurikuler di '.setting('school_name').'.')

@section('content')
@include('site._hero', ['title' => 'Ekstrakurikuler', 'subtitle' => 'Salurkan minat dan bakat melalui beragam kegiatan di luar jam pelajaran.'])
<div class="mx-auto max-w-7xl space-y-14 px-4 py-14 sm:px-6 lg:px-8">
    @forelse ($items as $cat => $group)
        <section>
            <h2 class="mb-5 flex items-center gap-3 text-2xl font-bold text-slate-900 dark:text-white"><span class="h-8 w-1.5 rounded-full bg-gradient-to-b from-emerald-500 to-teal-500"></span>{{ $cat }}</h2>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($group as $e)
                    <div class="card group overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
                        <x-cover :src="$e->imageUrl()" icon="trophy" class="aspect-[16/8] w-full" :alt="$e->name" />
                        <div class="p-5"><h3 class="font-bold text-slate-900 dark:text-white">{{ $e->name }}</h3><p class="mt-2 line-clamp-3 text-sm text-slate-600 dark:text-slate-300">{{ $e->description }}</p>
                            <dl class="mt-3 space-y-1 text-xs text-slate-500">@if ($e->schedule)<div class="flex gap-2"><x-icon name="clock" class="size-3.5 shrink-0" /> {{ $e->schedule }}</div>@endif @if ($e->coach)<div class="flex gap-2"><x-icon name="user-round" class="size-3.5 shrink-0" /> Pembina: {{ $e->coach }}</div>@endif</dl></div>
                    </div>
                @endforeach
            </div>
        </section>
    @empty<div class="card"><x-empty icon="trophy" title="Belum ada data ekstrakurikuler" /></div>@endforelse
</div>
@endsection
