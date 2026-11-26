@extends('layouts.site')
@section('title', 'Berita & Pengumuman')
@section('meta_description', 'Berita, pengumuman, dan artikel terbaru dari '.setting('school_name').'.')

@section('content')
@include('site._hero', ['title' => 'Berita & Pengumuman', 'subtitle' => 'Kabar terbaru seputar kegiatan, prestasi, dan informasi resmi sekolah.'])
<div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_20rem] lg:px-8">
    <div>
        <div class="mb-6 flex flex-wrap items-center gap-2">
            <a href="{{ route('news.index') }}" class="badge tone-emerald !px-3 !py-1.5 {{ ! request('jenis') && ! request('kategori') ? 'ring-2 ring-emerald-500' : '' }}">Semua</a>
            @foreach (\App\Models\Post::TYPES as $k => $l)<a href="{{ route('news.index', ['jenis' => $k]) }}" class="badge tone-slate !px-3 !py-1.5 {{ request('jenis') === $k ? 'ring-2 ring-emerald-500' : '' }}">{{ $l }}</a>@endforeach
        </div>
        @if ($q)<p class="mb-4 text-sm text-slate-500">Hasil pencarian untuk "<b>{{ $q }}</b>"</p>@endif
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($posts as $p)
                <a href="{{ $p->url() }}" class="card group flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
                    <x-cover :src="$p->coverUrl()" icon="newspaper" class="aspect-[16/10] w-full" :alt="$p->title" />
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center gap-2"><x-badge :tone="$p->category?->color ?? 'emerald'">{{ $p->category?->name ?? \App\Models\Post::TYPES[$p->type] }}</x-badge><span class="text-xs text-slate-500">{{ tgl($p->published_at, 'd M Y') }}</span></div>
                        <h2 class="mt-2 line-clamp-2 text-lg font-bold text-slate-900 transition group-hover:text-emerald-700 dark:text-white">{{ $p->title }}</h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm text-slate-600 dark:text-slate-300">{{ $p->excerpt ?: excerpt($p->content, 140) }}</p>
                        <p class="mt-3 text-xs text-slate-400">{{ $p->readMinutes() }} menit baca · {{ number_format($p->views) }}× dibaca</p>
                    </div>
                </a>
            @empty
                <div class="card sm:col-span-2 xl:col-span-3"><x-empty icon="newspaper" title="Belum ada tulisan" text="Belum ada berita atau pengumuman yang sesuai." /></div>
            @endforelse
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
    </div>
    <aside class="space-y-6">
        <form action="{{ route('news.index') }}" class="card p-5"><label class="label">Cari tulisan</label><div class="flex gap-2"><input name="q" value="{{ $q }}" class="input" placeholder="Kata kunci…"><button class="btn btn-primary"><x-icon name="search" class="size-4" /></button></div></form>
        <div class="card p-5"><h3 class="mb-3 text-sm font-bold tracking-wider text-slate-500 uppercase">Kategori</h3><ul class="space-y-1">@foreach ($categories as $c)<li><a href="{{ route('news.index', ['kategori' => $c->slug]) }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-emerald-50 dark:text-slate-300 dark:hover:bg-white/5">{{ $c->name }}<span class="text-xs text-slate-400">{{ $c->posts_count }}</span></a></li>@endforeach</ul></div>
        <div class="card p-5"><h3 class="mb-3 text-sm font-bold tracking-wider text-slate-500 uppercase">Terpopuler</h3><ol class="space-y-3">@foreach ($popular as $i => $p)<li class="flex gap-3"><span class="text-2xl font-extrabold text-emerald-200">{{ $i + 1 }}</span><a href="{{ $p->url() }}" class="line-clamp-2 text-sm font-semibold text-slate-700 hover:text-emerald-700 dark:text-slate-200">{{ $p->title }}</a></li>@endforeach</ol></div>
    </aside>
</div>
@endsection
