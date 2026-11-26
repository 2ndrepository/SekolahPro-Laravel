@extends('layouts.site')
@section('title', 'Perpustakaan')
@section('meta_description', 'Katalog perpustakaan '.setting('school_name').': cari buku, penulis, dan cek ketersediaan.')

@section('content')
@include('site._hero', ['title' => 'Perpustakaan', 'subtitle' => $totals['titles'].' judul · '.number_format($totals['copies']).' eksemplar. Cari koleksi dan cek ketersediaannya.'])
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <form class="card mb-8 flex flex-col gap-3 p-4 lg:flex-row lg:items-center">
        <div class="relative flex-1"><x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" /><input name="q" value="{{ $q }}" class="input pl-10" placeholder="Cari judul, penulis, penerbit, atau ISBN…"></div>
        <select name="kategori" class="input lg:w-56" onchange="this.form.submit()"><option value="">Semua Kategori</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->name }}</option>@endforeach</select>
        <label class="flex items-center gap-2 text-sm font-medium text-slate-600 dark:text-slate-300"><input type="checkbox" name="tersedia" value="1" class="check" @checked(request('tersedia') === '1') onchange="this.form.submit()"> Hanya yang tersedia</label>
        <button class="btn btn-primary">Cari</button>
    </form>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($books as $b)
            <div class="card group flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
                <x-cover :src="$b->coverUrl()" icon="book-open" :tone="['emerald', 'indigo', 'amber', 'rose', 'sky', 'violet', 'teal'][$b->id % 7]" class="aspect-[3/4] w-full" :alt="$b->title" />
                <div class="flex flex-1 flex-col p-4">
                    <x-badge tone="slate">{{ $b->category?->name ?? 'Umum' }}</x-badge>
                    <h2 class="mt-2 line-clamp-2 text-sm font-bold text-slate-900 dark:text-white">{{ $b->title }}</h2>
                    <p class="text-xs text-slate-500">{{ $b->author }}@if ($b->year) · {{ $b->year }}@endif</p>
                    <div class="mt-auto flex items-center justify-between pt-3 text-xs"><span class="text-slate-400">Rak {{ $b->shelf ?: '—' }}</span>
                        @if ($b->available > 0)<x-badge tone="emerald" dot>{{ $b->available }} tersedia</x-badge>@else<x-badge tone="rose" dot>Dipinjam</x-badge>@endif</div>
                </div>
            </div>
        @empty<div class="card sm:col-span-2 lg:col-span-4"><x-empty icon="library" title="Buku tidak ditemukan" text="Coba kata kunci lain." /></div>@endforelse
    </div>
    <div class="mt-8">{{ $books->links() }}</div>
    <p class="mt-8 rounded-2xl bg-emerald-50 p-5 text-sm text-emerald-900 dark:bg-emerald-500/10 dark:text-emerald-200">📚 Peminjaman dilakukan langsung di perpustakaan sekolah dengan menunjukkan kartu pelajar. Batas pinjam {{ setting('library_max_items') }} buku selama {{ setting('library_loan_days') }} hari; keterlambatan dikenai denda {{ rupiah(setting('library_fine_per_day')) }}/hari.</p>
</div>
@endsection
