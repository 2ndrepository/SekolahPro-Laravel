@extends('layouts.app')
@section('title', 'Kuota Penerimaan')

@section('content')
@php
    $sumQuota = $quotas->sum('quota');
    $sumTaken = $taken->sum('c');
@endphp
<x-page-header title="Kuota Penerimaan" subtitle="Daya tampung per jurusan dan jalur. Seleksi otomatis tidak akan menerima melebihi kuota.">
    <x-slot:actions>
        <form method="GET"><select name="year" class="input !w-44" onchange="this.form.submit()">@foreach ($years as $y)<option value="{{ $y->id }}" @selected($year?->id === $y->id)>TA {{ $y->name }}</option>@endforeach</select></form>
    </x-slot:actions>
</x-page-header>

@if (! $year)
    <div class="card"><x-empty icon="calendar-days" title="Belum ada tahun ajaran" text="Buat tahun ajaran terlebih dahulu." /></div>
@elseif ($majors->isEmpty() || $tracks->isEmpty())
    <div class="card"><x-empty icon="gauge" title="Jurusan atau jalur belum tersedia" text="Tambahkan jurusan dan jalur pendaftaran aktif terlebih dahulu."><a href="{{ route('tracks.index') }}" class="btn btn-primary">Atur Jalur</a></x-empty></div>
@else
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <x-stat label="Total Kuota" :value="$sumQuota" icon="gauge" tone="emerald" />
    <x-stat label="Sudah Terisi" :value="$sumTaken" icon="check-check" tone="indigo" hint="diterima + daftar ulang" />
    <x-stat label="Sisa Kursi" :value="max(0, $sumQuota - $sumTaken)" icon="armchair" tone="amber" />
    <x-stat label="Keterisian" :value="$sumQuota > 0 ? round($sumTaken / $sumQuota * 100).'%' : '0%'" icon="chart-pie" tone="teal" />
</div>

<form method="POST" action="{{ route('quotas.save') }}">
    @csrf
    <input type="hidden" name="academic_year_id" value="{{ $year->id }}">
    @error('quota')<div class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700 ring-1 ring-rose-200">{{ $message }}</div>@enderror
    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead><tr>
                    <th>Jurusan</th>
                    @foreach ($tracks as $t)<th class="text-center">{{ $t->name }}</th>@endforeach
                    <th class="num">Total</th>
                </tr></thead>
                <tbody>
                @foreach ($majors as $m)
                    <tr>
                        <td><div class="tone-{{ $m->color }} flex items-center gap-3"><span class="tile tile-solid size-9"><x-icon :name="$m->icon" class="size-4" /></span><div><p class="font-semibold text-slate-900 dark:text-white">{{ $m->name }}</p><p class="text-xs text-slate-500">{{ $m->code }}</p></div></div></td>
                        @php $rowQuota = 0; $rowTaken = 0; @endphp
                        @foreach ($tracks as $t)
                            @php
                                $k = $m->id.'-'.$t->id;
                                $qv = $quotas[$k]->quota ?? 0; $tk = (int) ($taken[$k]->c ?? 0); $cd = (int) ($candidates[$k]->c ?? 0);
                                $rowQuota += $qv; $rowTaken += $tk;
                                $pct = $qv > 0 ? min(100, round($tk / $qv * 100)) : 0;
                            @endphp
                            <td class="text-center">
                                <input type="number" min="{{ $tk }}" max="5000" name="quota[{{ $m->id }}][{{ $t->id }}]" value="{{ $qv }}" @disabled(! $canManage) class="input !w-20 text-center font-semibold">
                                <div class="mx-auto mt-2 h-1.5 w-20 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10"><div class="h-full rounded-full {{ $pct >= 100 ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $pct }}%"></div></div>
                                <p class="mt-1 text-[11px] text-slate-500">{{ $tk }} terisi · {{ $cd }} kandidat</p>
                            </td>
                        @endforeach
                        <td class="num"><span class="text-lg font-bold text-slate-900 dark:text-white">{{ $rowQuota }}</span><p class="text-[11px] text-slate-500">{{ $rowTaken }} terisi</p></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if ($canManage)
        <div class="flex items-center justify-between border-t border-slate-100 p-4 dark:border-white/[0.06]">
            <p class="text-xs text-slate-500">Kuota tidak dapat diturunkan di bawah jumlah pendaftar yang sudah diterima.</p>
            <button class="btn btn-primary"><x-icon name="save" class="size-4" /> Simpan Kuota</button>
        </div>
        @endif
    </div>
</form>
@endif
@endsection
