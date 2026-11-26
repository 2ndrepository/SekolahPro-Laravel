@extends('layouts.site')
@section('title', 'Lacak Pengaduan')

@section('content')
@include('site._hero', ['title' => 'Lacak Pengaduan', 'subtitle' => 'Masukkan nomor tiket dan email untuk melihat status dan tanggapan.'])
<div class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
    @if (session('created') && $c)
        <div class="mb-6 rounded-2xl bg-emerald-50 p-5 text-emerald-900 ring-1 ring-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-100 dark:ring-emerald-500/30">
            <p class="font-bold">Pengaduan berhasil dikirim ✔</p><p class="mt-1 text-sm">Simpan nomor tiket Anda: <b class="font-mono text-lg">{{ $c->ticket_no }}</b>. Gunakan bersama email Anda untuk melacak status.</p></div>
    @endif
    <form method="GET" class="card mb-8 grid gap-3 p-4 sm:grid-cols-[1fr_1fr_auto]">
        <input name="ticket" value="{{ request('ticket') }}" class="input font-mono uppercase" placeholder="ADU-2611-0001" required>
        <input type="email" name="email" value="{{ request('email') }}" class="input" placeholder="Email saat mengirim" required>
        <button class="btn btn-primary"><x-icon name="search" class="size-4" /> Lacak</button>
    </form>
    @if ($notFound)<div class="card"><x-empty icon="search" title="Tiket tidak ditemukan" text="Periksa kembali nomor tiket dan email yang Anda masukkan." /></div>@endif
    @if ($c)
        <div class="card card-pad">
            <div class="flex flex-wrap items-start justify-between gap-3"><div><p class="font-mono text-sm font-semibold text-emerald-700">{{ $c->ticket_no }}</p><h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $c->subject }}</h2><p class="text-xs text-slate-500">{{ $c->category }} · {{ tgl($c->created_at, 'd F Y H:i') }}</p></div><x-badge :tone="$c->statusTone()" dot class="!px-3 !py-1.5 !text-sm">{{ $c->statusLabel() }}</x-badge></div>
            <p class="mt-4 whitespace-pre-line text-slate-700 dark:text-slate-200">{{ $c->message }}</p>
        </div>
        <h3 class="mt-8 mb-3 font-bold text-slate-900 dark:text-white">Tanggapan Sekolah</h3>
        <div class="space-y-3">
            @forelse ($c->replies as $r)
                <div class="card border-l-4 border-emerald-500 p-5"><p class="whitespace-pre-line text-slate-700 dark:text-slate-200">{{ $r->message }}</p><p class="mt-2 text-xs text-slate-500">{{ $r->user?->name ?? 'Petugas' }} · {{ tgl($r->created_at, 'd M Y H:i') }}</p></div>
            @empty<div class="card"><x-empty icon="clock" title="Belum ada tanggapan" text="Pengaduan Anda sedang ditinjau. Silakan cek kembali nanti." /></div>@endforelse
        </div>
    @endif
</div>
@endsection
