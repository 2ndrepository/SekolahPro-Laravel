@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam')); @endphp
<x-page-header :title="$greet.', '.explode(' ', $user->name)[0].' 👋'" :subtitle="$user->roleLabel().' · '.tgl(now(), 'l, d F Y').($year ? ' · TA '.$year->name : '')">
    <x-slot:actions>
        @can('ppdb.view')<a href="{{ route('applicants.index') }}" class="btn btn-secondary"><x-icon name="users" class="size-4" /> Pendaftar</a>@endcan
        @can('reports.view')<a href="{{ route('reports.index') }}" class="btn btn-primary"><x-icon name="chart-column" class="size-4" /> Laporan</a>@endcan
    </x-slot:actions>
</x-page-header>

@if (! empty($openBatch))
<div class="card relative mb-6 overflow-hidden p-5">
    <div class="pointer-events-none absolute -top-10 -right-10 size-44 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="relative flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-4"><span class="tone-emerald tile tile-solid size-12 rounded-2xl"><x-icon name="sparkles" class="size-6" /></span>
            <div><p class="font-bold text-slate-900 dark:text-white">PPDB sedang dibuka — {{ $openBatch->name }}</p><p class="text-sm text-slate-500">Ditutup {{ tgl($openBatch->end_date, 'd F Y') }} · sisa {{ max(0, (int) today()->diffInDays($openBatch->end_date, false)) }} hari</p></div></div>
        @can('ppdb.select')<a href="{{ route('selection.index') }}" class="btn btn-secondary">Seleksi & Pengumuman</a>@endcan
    </div>
</div>
@endif

{{-- Kartu statistik --}}
<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach ($cards as [$label, $value, $icon, $tone, $hint, $href])
        <x-stat :label="$label" :value="$value" :icon="$icon" :tone="$tone" :hint="$hint" :href="$href" />
    @endforeach
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    @if (isset($chartDaily))
    <div class="card card-pad xl:col-span-2">
        <div class="mb-4 flex items-center justify-between"><div><h3 class="card-title">Pendaftar Masuk</h3><p class="text-xs text-slate-500">30 hari terakhir</p></div></div>
        <div class="h-64" x-data="appChart(@js($chartDaily))"><canvas x-ref="canvas"></canvas></div>
    </div>
    <div class="card card-pad">
        <div class="mb-4"><h3 class="card-title">Peminat per Jurusan</h3><p class="text-xs text-slate-500">Pilihan pertama pendaftar</p></div>
        @if (count($chartMajor['labels']))
            <div class="mx-auto h-48 max-w-[12rem]" x-data="appChart(@js($chartMajor))"><canvas x-ref="canvas"></canvas></div>
            <ul class="mt-4 space-y-1.5 text-sm">@foreach ($chartMajor['labels'] as $i => $l)<li class="flex items-center justify-between gap-2"><span class="flex min-w-0 items-center gap-2"><span class="size-2.5 shrink-0 rounded-full" style="background: {{ ['#10b981', '#6366f1', '#f59e0b', '#ec4899', '#0ea5e9', '#8b5cf6', '#f97316', '#14b8a6'][$i % 8] }}"></span><span class="truncate text-slate-600 dark:text-slate-300">{{ $l }}</span></span><b class="text-slate-900 dark:text-white">{{ $chartMajor['datasets'][0]['data'][$i] }}</b></li>@endforeach</ul>
        @else<x-empty icon="chart-pie" title="Belum ada data" />@endif
    </div>
    @endif

    @if (isset($chartQuota) && count($chartQuota['labels']))
    <div class="card card-pad xl:col-span-2">
        <div class="mb-4"><h3 class="card-title">Kuota vs Terisi</h3><p class="text-xs text-slate-500">Per jurusan, TA {{ $year?->name }}</p></div>
        <div class="h-60" x-data="appChart(@js($chartQuota))"><canvas x-ref="canvas"></canvas></div>
    </div>
    @endif
    @if (isset($funnel) && $funnel->isNotEmpty())
    <div class="card card-pad">
        <div class="mb-4"><h3 class="card-title">Status Pendaftar</h3></div>
        @php $max = max(1, $funnel->max('count')); @endphp
        <div class="space-y-3">@foreach ($funnel as $f)<div class="tone-{{ $f['tone'] }}"><div class="mb-1 flex justify-between text-xs"><span class="font-medium text-slate-600 dark:text-slate-300">{{ $f['label'] }}</span><b class="text-slate-900 dark:text-white">{{ $f['count'] }}</b></div><div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10"><div class="h-full rounded-full" style="width: {{ round($f['count'] / $max * 100) }}%; background: var(--tone-solid)"></div></div></div>@endforeach</div>
    </div>
    @endif

    @if (isset($chartMoney))
    <div class="card card-pad xl:col-span-2">
        <div class="mb-4"><h3 class="card-title">Pemasukan 6 Bulan Terakhir</h3><p class="text-xs text-slate-500">Pembayaran lunas (terverifikasi)</p></div>
        <div class="h-60" x-data="appChart(@js($chartMoney))"><canvas x-ref="canvas"></canvas></div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between p-5 pb-3"><h3 class="card-title">Menunggu Verifikasi Bayar</h3><a href="{{ route('payments.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-emerald-600">Semua</a></div>
        <div class="divide-y divide-slate-100 dark:divide-white/[0.06]">
            @forelse ($pendingPayments as $p)<a href="{{ route('payments.show', $p->id) }}" class="flex items-center justify-between gap-3 px-5 py-3 transition hover:bg-slate-50 dark:hover:bg-white/5"><div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $p->payerName() }}</p><p class="truncate text-xs text-slate-500">{{ $p->type?->name }}</p></div><b class="shrink-0 text-sm">{{ rupiah($p->amount) }}</b></a>
            @empty<p class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada yang menunggu 🎉</p>@endforelse
        </div>
    </div>
    @endif

    @if (isset($chartGrade) && count($chartGrade['labels']))
    <div class="card card-pad">
        <div class="mb-4"><h3 class="card-title">Siswa per Tingkat</h3></div>
        <div class="h-52" x-data="appChart(@js($chartGrade))"><canvas x-ref="canvas"></canvas></div>
    </div>
    @endif

    @if (isset($recentApplicants))
    <div class="card xl:col-span-2">
        <div class="flex items-center justify-between p-5 pb-3"><h3 class="card-title">Pendaftar Terbaru</h3><a href="{{ route('applicants.index') }}" class="text-xs font-semibold text-emerald-600">Lihat semua</a></div>
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Nama</th><th>Jalur / Jurusan</th><th>Status</th><th>Dikirim</th></tr></thead>
            <tbody>@forelse ($recentApplicants as $a)<tr>
                <td><a href="{{ route('applicants.show', $a->id) }}" class="font-semibold text-slate-900 hover:text-emerald-600 dark:text-white">{{ $a->full_name }}</a><p class="font-mono text-xs text-slate-500">{{ $a->registration_no }}</p></td>
                <td>{{ $a->track?->name }}<p class="text-xs text-slate-500">{{ $a->major?->name }}</p></td>
                <td><x-badge :tone="$a->statusTone()" dot>{{ $a->statusLabel() }}</x-badge></td>
                <td class="whitespace-nowrap text-slate-500">{{ $a->submitted_at?->diffForHumans() }}</td></tr>
            @empty<tr><td colspan="4" class="py-8 text-center text-sm text-slate-500">Belum ada pendaftar.</td></tr>@endforelse</tbody></table></div>
    </div>
    @endif

    @if (isset($overdueLoans) && $overdueLoans->isNotEmpty())
    <div class="card">
        <div class="flex items-center justify-between p-5 pb-3"><h3 class="card-title">Buku Terlambat</h3><a href="{{ route('loans.index', ['status' => 'overdue']) }}" class="text-xs font-semibold text-emerald-600">Semua</a></div>
        <div class="divide-y divide-slate-100 dark:divide-white/[0.06]">@foreach ($overdueLoans as $l)<div class="px-5 py-3"><p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $l->book?->title }}</p><p class="text-xs text-slate-500">{{ $l->borrowerName() }} · <span class="font-semibold text-rose-600">{{ $l->lateDays() }} hari</span></p></div>@endforeach</div>
    </div>
    @endif

    <div class="card">
        <div class="flex items-center justify-between p-5 pb-3"><h3 class="card-title">Agenda Mendatang</h3>@can('events.manage')<a href="{{ route('events.index') }}" class="text-xs font-semibold text-emerald-600">Kelola</a>@endcan</div>
        <div class="space-y-3 px-5 pb-5">@forelse ($upcomingEvents as $e)
            <div class="tone-{{ $e->tone() }} flex gap-3"><div class="tile tile-solid h-12 w-11 shrink-0 flex-col rounded-xl leading-none"><span class="text-lg font-extrabold">{{ $e->start_date->format('d') }}</span><span class="text-[9px] font-bold uppercase">{{ tgl($e->start_date, 'M') }}</span></div>
                <div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $e->title }}</p><p class="text-xs text-slate-500">{{ $e->categoryLabel() }}@if ($e->location) · {{ $e->location }}@endif</p></div></div>
        @empty<p class="py-6 text-center text-sm text-slate-500">Belum ada agenda.</p>@endforelse</div>
    </div>
</div>
@endsection
