@extends('layouts.site')
@section('title', $page->seo_title ?: $page->title)
@section('meta_description', $page->seo_description ?: excerpt($page->content, 160))
@section('meta_keywords', $page->seo_keywords)
@if ($page->image)@section('og_image', $page->imageUrl())@endif

@section('content')
@include('site._hero', ['title' => $page->title])
<div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_18rem] lg:px-8">
    <article>
        @if ($page->image)<img src="{{ $page->imageUrl() }}" alt="{{ $page->title }}" class="mb-8 aspect-[16/8] w-full rounded-3xl object-cover shadow-lg">@endif
        <div class="rich">{!! $page->content !!}</div>
        <p class="mt-10 text-xs text-slate-400">Terakhir diperbarui {{ tgl($page->updated_at, 'd F Y') }}</p>
    </article>
    <aside class="space-y-6">
        <div class="card p-5"><h3 class="mb-3 text-sm font-bold tracking-wider text-slate-500 uppercase">Halaman Profil</h3>
            <ul class="space-y-1">@foreach ($others as $o)<li><a href="{{ $o->url() }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium {{ $o->id === $page->id ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-white/5' }}"><x-icon name="chevron-right" class="size-3.5" /> {{ $o->title }}</a></li>@endforeach
                <li><a href="{{ route('teachers.public') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-white/5"><x-icon name="chevron-right" class="size-3.5" /> Guru & Staf</a></li></ul></div>
        <div class="rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 p-6 text-white"><p class="text-lg font-bold">Pendaftaran PPDB</p><p class="mt-1 text-sm text-emerald-50/90">Informasi jadwal, kuota, dan cara mendaftar.</p><a href="{{ route('ppdb.info') }}" class="btn mt-4 !bg-white text-emerald-800">Lihat Informasi</a></div>
    </aside>
</div>
@endsection
