@extends('layouts.app')
@section('title', $item->title)

@section('content')
<x-page-header :title="$item->title" :subtitle="($item->event_date ? tgl($item->event_date, 'd F Y').' · ' : '').$photos->count().' foto'" :back="route('galleries.index')">
    <x-slot:actions>
        @if ($item->is_published)<a href="{{ route('gallery.show', $item->id) }}" target="_blank" class="btn btn-secondary"><x-icon name="external-link" class="size-4" /> Lihat di website</a>@endif
    </x-slot:actions>
</x-page-header>

@if ($canManage)
<form method="POST" action="{{ route('galleries.photos.add', $item->id) }}" enctype="multipart/form-data" class="card card-pad mb-6 flex flex-col gap-3 sm:flex-row sm:items-center">@csrf
    <div class="flex-1"><label class="label">Unggah foto (bisa banyak sekaligus, maks. 20 foto @ 4 MB)</label>
        <input type="file" name="photos[]" multiple required accept="image/png,image/jpeg,image/webp" class="block w-full text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">
        @error('photos')<p class="error-text">{{ $message }}</p>@enderror @error('photos.*')<p class="error-text">{{ $message }}</p>@enderror</div>
    <button class="btn btn-primary"><x-icon name="upload" class="size-4" /> Unggah</button>
</form>
@endif

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @forelse ($photos as $p)
        <div class="card overflow-hidden">
            <div class="relative"><img src="{{ $p->url() }}" class="aspect-[4/3] w-full object-cover" alt="" loading="lazy">
                @if ($item->cover === $p->image)<span class="absolute top-2 left-2"><x-badge tone="emerald">Sampul</x-badge></span>@endif</div>
            @if ($canManage)
            <div class="space-y-2 p-3">
                <form method="POST" action="{{ route('galleries.photos.update', [$item->id, $p->id]) }}" class="flex gap-1.5">@csrf @method('PUT')
                    <input name="caption" value="{{ $p->caption }}" placeholder="Keterangan…" class="input !py-1.5 text-xs">
                    <button class="btn btn-secondary btn-sm" title="Simpan"><x-icon name="check" class="size-3.5" /></button>
                    <button name="as_cover" value="1" class="btn btn-secondary btn-sm" title="Jadikan sampul"><x-icon name="image" class="size-3.5" /></button></form>
                <form method="POST" action="{{ route('galleries.photos.remove', [$item->id, $p->id]) }}" data-confirm="Hapus foto ini?" data-confirm-title="Hapus Foto" data-confirm-button="Ya, hapus">@csrf @method('DELETE')
                    <button class="text-xs font-semibold text-rose-600 hover:underline">Hapus foto</button></form>
            </div>
            @elseif ($p->caption)<p class="p-3 text-xs text-slate-500">{{ $p->caption }}</p>@endif
        </div>
    @empty
        <div class="card sm:col-span-2 lg:col-span-4"><x-empty icon="image" title="Album masih kosong" text="Unggah foto kegiatan menggunakan formulir di atas." /></div>
    @endforelse
</div>
@endsection
