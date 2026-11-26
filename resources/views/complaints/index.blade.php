@extends('layouts.app')
@section('title', 'Pengaduan')

@section('content')
<x-page-header title="Pengaduan & Aspirasi" subtitle="Pengaduan masyarakat yang masuk melalui website, lengkap dengan nomor tiket dan riwayat tanggapan." />
<div class="mb-6 flex flex-wrap gap-2">
    <a href="{{ route('complaints.index') }}" class="badge tone-emerald !px-3 !py-1.5 {{ ! request('status') ? 'ring-2 ring-emerald-500' : '' }}">Semua <b class="ml-1">{{ $counts->sum() }}</b></a>
    @foreach (\App\Models\Complaint::STATUSES as $k => [$l, $t])<a href="{{ route('complaints.index', ['status' => $k]) }}" class="badge tone-{{ $t }} !px-3 !py-1.5 {{ request('status') === $k ? 'ring-2 ring-slate-400' : '' }}">{{ $l }} <b class="ml-1">{{ $counts[$k] ?? 0 }}</b></a>@endforeach
</div>
<div class="card">
    <form method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 lg:flex-row lg:items-center dark:border-white/[0.06]">
        @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <div class="relative flex-1"><x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" /><input name="q" value="{{ $q }}" placeholder="Cari tiket, judul, nama pelapor…" class="input pl-10"></div>
        <select name="category" class="input lg:w-52" onchange="this.form.submit()"><option value="">Semua Kategori</option>@foreach (\App\Models\Complaint::CATEGORIES as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select>
        <select name="priority" class="input lg:w-40" onchange="this.form.submit()"><option value="">Semua Prioritas</option>@foreach (\App\Models\Complaint::PRIORITIES as $k => [$l])<option value="{{ $k }}" @selected(request('priority') === $k)>{{ $l }}</option>@endforeach</select>
        <button class="btn btn-secondary">Cari</button>
    </form>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Tiket</th><th>Pelapor</th><th>Kategori</th><th>Prioritas</th><th>Status</th><th>Ditangani</th><th class="w-16 text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $c)
            <tr>
                <td><a href="{{ route('complaints.show', $c->id) }}" class="font-semibold text-slate-900 hover:text-emerald-600 dark:text-white">{{ $c->subject }}</a><p class="font-mono text-xs text-slate-500">{{ $c->ticket_no }} · {{ tgl($c->created_at, 'd M Y H:i') }}</p></td>
                <td>{{ $c->name }}<p class="text-xs text-slate-500">{{ $c->email }}</p></td>
                <td>{{ $c->category }}</td>
                <td><x-badge :tone="\App\Models\Complaint::PRIORITIES[$c->priority][1]">{{ \App\Models\Complaint::PRIORITIES[$c->priority][0] }}</x-badge></td>
                <td><x-badge :tone="$c->statusTone()" dot>{{ $c->statusLabel() }}</x-badge>@if ($c->replies_count)<p class="mt-0.5 text-[11px] text-slate-400">{{ $c->replies_count }} tanggapan</p>@endif</td>
                <td class="text-slate-500">{{ $c->assignee?->name ?? '—' }}</td>
                <td class="text-right"><a href="{{ route('complaints.show', $c->id) }}" class="btn-icon"><x-icon name="eye" class="size-4" /></a></td>
            </tr>
        @empty<tr><td colspan="7"><x-empty icon="message-square-warning" title="Tidak ada pengaduan" text="Pengaduan dari formulir website akan tampil di sini." /></td></tr>@endforelse
        </tbody></table></div>
    {{ $items->links() }}
</div>
@endsection
