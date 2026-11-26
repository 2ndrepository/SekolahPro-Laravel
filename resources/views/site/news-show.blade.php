@extends('layouts.site')
@section('title', $post->seo_title ?: $post->title)
@section('meta_description', $post->seo_description ?: ($post->excerpt ?: excerpt($post->content, 160)))
@section('meta_keywords', $post->seo_keywords)
@section('og_type', 'article')
@if ($post->cover)@section('og_image', $post->coverUrl())@endif

@push('jsonld')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'NewsArticle', 'headline' => $post->title, 'datePublished' => $post->published_at?->toIso8601String(), 'dateModified' => $post->updated_at->toIso8601String(),
    'author' => ['@type' => 'Person', 'name' => $post->author?->name ?? setting('school_name')], 'image' => $post->coverUrl(), 'publisher' => ['@type' => 'Organization', 'name' => setting('school_name')], 'mainEntityOfPage' => $post->url()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@include('site._hero', ['title' => $post->title, 'crumb' => \App\Models\Post::TYPES[$post->type] ?? 'Berita'])
<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-500">
        <x-badge :tone="$post->category?->color ?? 'emerald'">{{ $post->category?->name ?? \App\Models\Post::TYPES[$post->type] }}</x-badge>
        <span class="inline-flex items-center gap-1.5"><x-icon name="calendar-days" class="size-4" /> {{ tgl($post->published_at, 'd F Y') }}</span>
        <span class="inline-flex items-center gap-1.5"><x-icon name="user-round" class="size-4" /> {{ $post->author?->name ?? 'Redaksi' }}</span>
        <span class="inline-flex items-center gap-1.5"><x-icon name="eye" class="size-4" /> {{ number_format($post->views) }}×</span>
        <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="size-4" /> {{ $post->readMinutes() }} menit baca</span>
    </div>
    @if ($post->cover)<img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" class="mb-8 aspect-[16/9] w-full rounded-3xl object-cover shadow-lg">@endif
    <article class="rich text-lg">{!! $post->content !!}</article>

    <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-6 dark:border-white/10">
        <span class="text-sm font-semibold text-slate-500">Bagikan:</span>
        <a target="_blank" rel="noopener" href="{{ wa_link(null, $post->title.' '.$post->url()) }}" class="btn btn-secondary btn-sm">WhatsApp</a>
        <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($post->url()) }}" class="btn btn-secondary btn-sm">Facebook</a>
        <button type="button" class="btn btn-secondary btn-sm" onclick="copyText('{{ $post->url() }}', this)">Salin Tautan</button>
    </div>

    @if ($related->isNotEmpty())
    <h2 class="mt-14 mb-5 text-2xl font-bold text-slate-900 dark:text-white">Tulisan Terkait</h2>
    <div class="grid gap-5 sm:grid-cols-3">@foreach ($related as $r)
        <a href="{{ $r->url() }}" class="card group overflow-hidden transition hover:-translate-y-1 hover:shadow-lg"><x-cover :src="$r->coverUrl()" icon="newspaper" class="aspect-[16/10] w-full" /><div class="p-4"><p class="line-clamp-2 text-sm font-bold text-slate-900 group-hover:text-emerald-700 dark:text-white">{{ $r->title }}</p><p class="mt-1 text-xs text-slate-500">{{ tgl($r->published_at, 'd M Y') }}</p></div></a>
    @endforeach</div>
    @endif
</div>
@endsection
