@extends('layouts.site')
@section('title', 'Prestasi')
@section('meta_description', 'Prestasi akademik dan non-akademik siswa '.setting('school_name').'.')

@section('content')
@include('site._hero', ['title' => 'Prestasi', 'subtitle' => 'Capaian membanggakan peserta didik dan sekolah.'])
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap gap-2">
        <a href="{{ route('achievements.public') }}" class="badge tone-emerald !px-3 !py-1.5 {{ ! request('tingkat') ? 'ring-2 ring-emerald-500' : '' }}">Semua Tingkat</a>
        @foreach (\App\Models\Achievement::LEVELS as $k => $l)<a href="{{ route('achievements.public', ['tingkat' => $k]) }}" class="badge tone-slate !px-3 !py-1.5 {{ request('tingkat') === $k ? 'ring-2 ring-emerald-500' : '' }}">{{ $l }}</a>@endforeach
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($items as $a)
            <div class="card overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
                <x-cover :src="$a->imageUrl()" icon="trophy" tone="amber" class="aspect-[16/8] w-full" :alt="$a->title" />
                <div class="p-5"><p class="text-xs font-bold tracking-wider text-amber-600 uppercase">{{ \App\Models\Achievement::LEVELS[$a->level] ?? $a->level }} · {{ $a->year }}</p>
                    <h2 class="mt-1 font-bold text-slate-900 dark:text-white">{{ $a->title }}</h2>@if ($a->person)<p class="mt-1 text-sm font-medium text-emerald-700 dark:text-emerald-400">{{ $a->person }}</p>@endif
                    @if ($a->description)<p class="mt-2 line-clamp-3 text-sm text-slate-600 dark:text-slate-300">{{ $a->description }}</p>@endif</div>
            </div>
        @empty<div class="card sm:col-span-2 lg:col-span-3"><x-empty icon="medal" title="Belum ada data prestasi" /></div>@endforelse
    </div>
    <div class="mt-8">{{ $items->links() }}</div>
</div>
@endsection
