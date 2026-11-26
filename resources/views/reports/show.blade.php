@extends('layouts.app')
@section('title', $title)

@section('content')
<x-page-header :title="$title" :subtitle="$subtitle" :back="route('reports.index')">
    <x-slot:actions>
        <button type="button" onclick="window.print()" class="btn btn-secondary"><x-icon name="printer" class="size-4" /> Cetak</button>
        @if ($canExport)
            <a href="{{ request()->fullUrlWithQuery(['format' => 'csv']) }}" class="btn btn-secondary"><x-icon name="file-spreadsheet" class="size-4" /> CSV</a>
            <a href="{{ request()->fullUrlWithQuery(['format' => 'pdf']) }}" class="btn btn-primary"><x-icon name="file-down" class="size-4" /> PDF</a>
        @endif
    </x-slot:actions>
</x-page-header>

@if ($filters)
<form method="GET" class="card no-print mb-5 flex flex-wrap items-end gap-3 p-4">
    @foreach ($filters as $f)
        <div class="min-w-[10rem] flex-1"><label class="label">{{ $f['label'] }}</label>
            @if (($f['type'] ?? '') === 'date')
                <input type="date" name="{{ $f['name'] }}" value="{{ request($f['name']) ?: ($f['name'] === 'from' ? now()->startOfMonth()->toDateString() : now()->toDateString()) }}" class="input">
            @else
                <select name="{{ $f['name'] }}" class="input"><option value="">Semua</option>@foreach ($f['options'] as $val => $lbl)<option value="{{ $val }}" @selected((string) request($f['name']) === (string) $val)>{{ $lbl }}</option>@endforeach</select>
            @endif
        </div>
    @endforeach
    <button class="btn btn-primary"><x-icon name="filter" class="size-4" /> Terapkan</button>
</form>
@endif

<div class="card overflow-hidden">
    <div class="hidden border-b-2 border-emerald-600 p-5 print:block"><p class="text-lg font-bold">{{ setting('school_name') }}</p><p class="text-xs">{{ setting('school_address') }}</p><p class="mt-2 font-bold uppercase">{{ $title }}</p><p class="text-xs">{{ $subtitle }}</p></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr>@foreach ($columns as $c)<th class="{{ ($c['align'] ?? '') === 'right' ? 'num' : '' }}">{{ $c['label'] }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>@foreach ($columns as $c)<td class="{{ ($c['align'] ?? '') === 'right' ? 'num' : '' }}">{{ report_cell($c['type'] ?? 'text', $row[$c['key']] ?? '') }}</td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($columns) }}"><x-empty icon="file-search" title="Tidak ada data" text="Ubah filter untuk melihat data lain." /></td></tr>
            @endforelse
            </tbody>
            @if (! empty($totals) && count($rows))
                <tfoot><tr class="bg-emerald-50 font-bold dark:bg-emerald-500/10">@foreach ($columns as $c)<td class="px-4 py-3 {{ ($c['align'] ?? '') === 'right' ? 'num' : '' }}">{{ isset($totals[$c['key']]) ? report_cell($c['type'] ?? 'text', $totals[$c['key']]) : '' }}</td>@endforeach</tr></tfoot>
            @endif
        </table>
    </div>
    <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-white/[0.06]">{{ count($rows) }} baris · dibuat {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }}</p>
</div>
@endsection
