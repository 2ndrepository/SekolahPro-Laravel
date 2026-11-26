@extends('layouts.site')
@section('title', 'Pusat Unduhan')
@section('meta_description', 'Unduh formulir, panduan, kalender, dan dokumen resmi '.setting('school_name').'.')

@section('content')
@include('site._hero', ['title' => 'Pusat Unduhan', 'subtitle' => 'Formulir, panduan, kalender akademik, dan dokumen resmi sekolah.'])
<div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
    <form class="card mb-10 flex gap-3 p-4"><input name="q" value="{{ $q }}" class="input" placeholder="Cari berkas…"><select name="kategori" class="input w-56" onchange="this.form.submit()"><option value="">Semua Kategori</option>@foreach ($categories as $c)<option @selected(request('kategori') === $c)>{{ $c }}</option>@endforeach</select><button class="btn btn-primary">Cari</button></form>
    @forelse ($groups as $cat => $items)
        <section class="mb-10">
            <h2 class="mb-4 flex items-center gap-3 text-xl font-bold text-slate-900 dark:text-white"><span class="h-7 w-1.5 rounded-full bg-gradient-to-b from-emerald-500 to-teal-500"></span>{{ $cat }}</h2>
            <div class="space-y-3">
                @foreach ($items as $d)
                    <div class="card flex items-center gap-4 p-4 transition hover:shadow-lg">
                        <span class="tone-{{ in_array($d->file_ext, ['pdf']) ? 'rose' : (in_array($d->file_ext, ['doc', 'docx']) ? 'sky' : (in_array($d->file_ext, ['xls', 'xlsx']) ? 'emerald' : 'amber')) }} tile size-12 shrink-0 rounded-xl text-[11px] font-extrabold uppercase">{{ $d->file_ext ?: 'file' }}</span>
                        <div class="min-w-0 flex-1"><h3 class="truncate font-bold text-slate-900 dark:text-white">{{ $d->title }}</h3><p class="line-clamp-1 text-sm text-slate-500">{{ $d->description }}</p><p class="mt-0.5 text-xs text-slate-400">{{ $d->sizeLabel() }} · {{ number_format($d->downloads_count) }}× diunduh · {{ tgl($d->created_at, 'd M Y') }}</p></div>
                        <a href="{{ $d->fileUrl() }}" class="btn btn-primary btn-sm shrink-0"><x-icon name="download" class="size-4" /> Unduh</a>
                    </div>
                @endforeach
            </div>
        </section>
    @empty<div class="card"><x-empty icon="file-down" title="Berkas tidak ditemukan" /></div>@endforelse
</div>
@endsection
