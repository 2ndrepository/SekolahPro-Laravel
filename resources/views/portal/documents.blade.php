@extends('layouts.app')
@section('title', 'Unggah Dokumen')

@section('content')
<x-page-header title="Unggah Dokumen Persyaratan" subtitle="Format JPG, PNG, atau PDF dengan ukuran maksimal 3 MB per berkas. Pastikan foto jelas dan terbaca." />

@if (! $editable)
    <div class="mb-6 rounded-2xl bg-sky-50 p-4 text-sm text-sky-800 ring-1 ring-sky-200 dark:bg-sky-500/10 dark:text-sky-200 dark:ring-sky-500/30">Pendaftaran sudah dikirim. Dokumen hanya dapat diganti jika panitia meminta perbaikan.</div>
@endif
@if (! $a->track_id)
    <div class="mb-6 rounded-2xl bg-amber-50 p-4 text-sm text-amber-800 ring-1 ring-amber-200 dark:bg-amber-500/10 dark:text-amber-200">Pilih <b>jalur pendaftaran</b> pada formulir agar daftar dokumen khusus jalur tampil.
        <a href="{{ route('portal.form') }}" class="font-semibold underline">Buka formulir</a></div>
@endif

<div class="grid gap-4 md:grid-cols-2">
@foreach ($docs['types'] as $t)
    @php $d = $docs['uploaded'][$t->id] ?? null; @endphp
    <div class="card card-pad animate-fade-up">
        <div class="flex items-start gap-3">
            <span class="tile size-11 rounded-xl {{ $d ? ($d->status === 'valid' ? 'tone-emerald' : ($d->status === 'invalid' ? 'tone-rose' : 'tone-sky')) : 'tone-slate' }}"><x-icon :name="$d ? ($d->status === 'valid' ? 'circle-check' : ($d->status === 'invalid' ? 'circle-x' : 'file-text')) : 'upload'" class="size-5" /></span>
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-slate-900 dark:text-white">{{ $t->name }} @if ($t->is_required)<span class="text-rose-500">*</span>@endif</p>
                @if ($t->description)<p class="text-xs text-slate-500">{{ $t->description }}</p>@endif
                @if ($d)
                    <div class="mt-2 flex flex-wrap items-center gap-2"><x-badge :tone="$d->statusTone()" dot>{{ $d->statusLabel() }}</x-badge>
                        <a href="{{ route('portal.documents.view', $d->id) }}" target="_blank" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Lihat berkas</a>
                        <span class="max-w-[10rem] truncate text-xs text-slate-400">{{ $d->original_name }}</span></div>
                    @if ($d->note)<p class="mt-2 rounded-lg bg-rose-50 px-3 py-2 text-xs text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">{{ $d->note }}</p>@endif
                @else
                    <p class="mt-1 text-xs {{ $t->is_required ? 'text-rose-500' : 'text-slate-400' }}">{{ $t->is_required ? 'Wajib — belum diunggah' : 'Opsional — belum diunggah' }}</p>
                @endif
            </div>
        </div>
        @if ($editable)
        <div class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center">
            <form method="POST" action="{{ route('portal.documents.upload', $t->id) }}" enctype="multipart/form-data" class="flex min-w-0 flex-1 flex-col gap-2 sm:flex-row sm:items-center">@csrf
                <input type="file" name="file" required accept=".jpg,.jpeg,.png,.pdf" class="block min-w-0 flex-1 text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">
                <button class="btn btn-primary btn-sm"><x-icon name="upload" class="size-3.5" /> {{ $d ? 'Ganti' : 'Unggah' }}</button>
            </form>
            @if ($d)
                <form method="POST" action="{{ route('portal.documents.delete', $d->id) }}" data-confirm="Hapus dokumen {{ $t->name }}?" data-confirm-title="Hapus Dokumen" data-confirm-button="Ya, hapus">@csrf @method('DELETE')
                    <button class="btn btn-secondary btn-sm text-rose-600" title="Hapus"><x-icon name="trash-2" class="size-3.5" /></button></form>
            @endif
        </div>
        @endif
    </div>
@endforeach
</div>
@error('file')<p class="error-text mt-4">{{ $message }}</p>@enderror

<div class="card card-pad mt-6 flex items-center justify-between">
    <p class="text-sm text-slate-500">{{ $docs['uploaded']->count() }} dari {{ $docs['types']->count() }} dokumen diunggah · {{ $docs['missing']->count() }} dokumen wajib belum lengkap</p>
    <a href="{{ route('portal.home') }}" class="btn btn-secondary">Kembali ke Beranda</a>
</div>
@endsection
