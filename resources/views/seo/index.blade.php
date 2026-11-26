@extends('layouts.app')
@section('title', 'SEO')

@section('content')
@php $tone = fn ($s) => $s >= 80 ? 'emerald' : ($s >= 55 ? 'amber' : 'rose'); @endphp
<x-page-header title="SEO Website" subtitle="Atur identitas mesin pencari, pantau kualitas SEO tiap halaman/berita, dan kelola pengalihan URL.">
    <x-slot:actions>
        <a href="{{ route('sitemap') }}" target="_blank" class="btn btn-secondary"><x-icon name="map" class="size-4" /> sitemap.xml</a>
        <a href="{{ route('robots') }}" target="_blank" class="btn btn-secondary"><x-icon name="bot" class="size-4" /> robots.txt</a>
        <a href="{{ route('redirects.index') }}" class="btn btn-secondary"><x-icon name="external-link" class="size-4" /> Pengalihan URL ({{ $redirects }})</a>
    </x-slot:actions>
</x-page-header>

<div class="grid gap-6 xl:grid-cols-3">
    <form method="POST" action="{{ route('seo.update') }}" enctype="multipart/form-data" class="card card-pad space-y-4 xl:col-span-1" x-data="{ t: @js(old('seo_title', setting('seo_title'))), d: @js(old('seo_description', setting('seo_description'))) }">
        @csrf @method('PUT')
        <h3 class="card-title">Pengaturan Global</h3>
        <div><label class="label">Judul Beranda (SEO)</label><input name="seo_title" x-model="t" class="input" required maxlength="160" @disabled(! $canManage)><p class="hint"><span x-text="t.length"></span>/60 karakter ideal</p>@error('seo_title')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div><label class="label">Deskripsi Meta</label><textarea name="seo_description" x-model="d" rows="3" class="input" required maxlength="300" @disabled(! $canManage)></textarea><p class="hint"><span x-text="d.length"></span>/160 karakter ideal</p>@error('seo_description')<p class="error-text">{{ $message }}</p>@enderror</div>
        <x-input name="seo_keywords" label="Kata Kunci" :value="old('seo_keywords', setting('seo_keywords'))" :disabled="! $canManage" />
        <div><label class="label">Gambar Pratinjau Media Sosial (OG)</label><input type="file" name="seo_og_image" accept="image/*" @disabled(! $canManage) class="block w-full text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">@if (setting('seo_og_image'))<img src="{{ upload_url(setting('seo_og_image')) }}" class="mt-2 h-20 rounded-lg ring-1 ring-slate-200" alt="">@endif @error('seo_og_image')<p class="error-text">{{ $message }}</p>@enderror</div>
        <x-input name="google_verification" label="Kode Verifikasi Google Search Console" :value="old('google_verification', setting('google_verification'))" hint="Isi nilai content dari meta google-site-verification." :disabled="! $canManage" />
        <x-input name="analytics_id" label="ID Google Analytics" :value="old('analytics_id', setting('analytics_id'))" placeholder="G-XXXXXXXXXX" :disabled="! $canManage" />
        <div class="rounded-xl bg-slate-50 p-4 dark:bg-white/5"><p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Pratinjau Google</p>
            <p class="mt-2 truncate text-lg text-blue-700 dark:text-blue-400" x-text="t || 'Judul halaman'"></p><p class="truncate text-xs text-emerald-700">{{ url('/') }}</p><p class="line-clamp-2 text-sm text-slate-600 dark:text-slate-300" x-text="d || 'Deskripsi halaman'"></p></div>
        @if ($canManage)<button class="btn btn-primary w-full"><x-icon name="save" class="size-4" /> Simpan</button>@endif
    </form>

    <div class="card xl:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-100 p-5 dark:border-white/[0.06]"><div><h3 class="card-title">Audit SEO Konten</h3><p class="text-xs text-slate-500">Diurutkan dari skor terendah. Klik "Perbaiki" untuk mengubah konten.</p></div>
            <div class="text-right"><p class="text-3xl font-extrabold {{ ['emerald' => 'text-emerald-600', 'amber' => 'text-amber-600', 'rose' => 'text-rose-600'][$tone($avg)] }}">{{ $avg }}</p><p class="text-[11px] text-slate-500">skor rata-rata</p></div></div>
        <div class="max-h-[40rem] divide-y divide-slate-100 overflow-y-auto dark:divide-white/[0.06]">
            @forelse ($rows as $r)
                <div class="flex gap-4 p-4">
                    <span class="tone-{{ $tone($r['score']) }} tile size-12 shrink-0 rounded-2xl text-base font-extrabold">{{ $r['score'] }}</span>
                    <div class="min-w-0 flex-1"><div class="flex items-center gap-2"><x-badge tone="slate">{{ $r['type'] }}</x-badge><a href="{{ $r['url'] }}" target="_blank" class="truncate font-semibold text-slate-900 hover:text-emerald-600 dark:text-white">{{ $r['title'] }}</a></div>
                        @if ($r['issues'])<ul class="mt-1.5 space-y-0.5 text-xs text-slate-500">@foreach (array_slice($r['issues'], 0, 3) as $i)<li class="flex gap-1.5"><x-icon name="triangle-alert" class="mt-0.5 size-3 shrink-0 text-amber-500" /> {{ $i }}</li>@endforeach</ul>@else<p class="mt-1 text-xs text-emerald-600">Sudah optimal ✔</p>@endif</div>
                    @if ($canManage)<a href="{{ $r['edit'] }}" class="btn btn-secondary btn-sm h-fit shrink-0">Perbaiki</a>@endif
                </div>
            @empty<x-empty icon="search-check" title="Belum ada konten terbit" />@endforelse
        </div>
    </div>
</div>
@endsection
