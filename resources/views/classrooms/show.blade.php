@extends('layouts.app')
@section('title', $item->name)

@section('content')
@php $active = $students->where('status', 'active'); @endphp
<div x-data="{ picked: [], all: false, mode: 'promote', toggle() { this.picked = this.all ? @js($active->pluck('id')->map(fn ($i) => (string) $i)->values()) : []; } }">
<x-page-header :title="$item->name" :subtitle="'TA '.$item->year?->name.' · '.($item->major?->name ?? 'Umum').' · Wali kelas: '.($item->homeroom?->name ?? '—')" :back="route('classrooms.index')">
    <x-slot:actions>
        <x-badge tone="emerald" class="!px-3 !py-1.5 !text-sm">{{ $active->count() }} / {{ $item->capacity }} siswa</x-badge>
        @can('documents.issue')<a href="{{ route('documents.class-cards', ['classroom_id' => $item->id]) }}" target="_blank" class="btn btn-secondary"><x-icon name="id-card" class="size-4" /> Kartu Pelajar</a>@endcan
        <a href="{{ route('reports.show', ['report' => 'students', 'classroom_id' => $item->id]) }}" class="btn btn-secondary"><x-icon name="chart-column" class="size-4" /> Daftar Siswa</a>
    </x-slot:actions>
</x-page-header>

<form method="POST" :action="mode === 'promote' ? '{{ route('classrooms.promote', $item->id) }}' : '{{ route('classrooms.graduate', $item->id) }}'">
@csrf
<div class="grid gap-6 xl:grid-cols-3">
    <div class="card xl:col-span-2">
        <div class="table-wrap"><table class="table">
            <thead><tr>@if ($canManage)<th class="w-10"><input type="checkbox" class="check" x-model="all" @change="toggle()" aria-label="Pilih semua"></th>@endif<th>Siswa</th><th>L/P</th><th>Kontak Orang Tua</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($students as $s)
                <tr>
                    @if ($canManage)<td>@if ($s->status === 'active')<input type="checkbox" name="students[]" value="{{ $s->id }}" x-model="picked" class="check">@endif</td>@endif
                    <td><a href="{{ route('students.show', $s->id) }}" class="font-semibold text-slate-900 hover:text-emerald-600 dark:text-white">{{ $s->name }}</a><p class="font-mono text-xs text-slate-500">{{ $s->nis }}</p></td>
                    <td>{{ $s->gender }}</td><td>{{ $s->parent_phone ?: '—' }}</td><td><x-badge :tone="$s->statusTone()" dot>{{ $s->statusLabel() }}</x-badge></td>
                </tr>
            @empty<tr><td colspan="5"><x-empty icon="graduation-cap" title="Kelas masih kosong" text="Tambahkan siswa dari menu Data Siswa atau lewat daftar ulang PPDB." /></td></tr>@endforelse
            </tbody>
        </table></div>
    </div>

    @if ($canManage)
    <div class="space-y-4">
        <div class="card card-pad space-y-4">
            <h3 class="card-title">Kenaikan Kelas / Kelulusan</h3>
            <p class="text-sm text-slate-500">Centang siswa pada tabel (<b x-text="picked.length"></b> dipilih), lalu pilih tindakan.</p>
            <div class="grid grid-cols-2 gap-2">
                <label class="flex cursor-pointer items-center justify-center rounded-xl p-2.5 text-sm font-semibold ring-1 ring-slate-200 dark:ring-white/10" :class="mode === 'promote' ? 'bg-emerald-50 !ring-2 !ring-emerald-500 text-emerald-700 dark:bg-emerald-500/10' : ''"><input type="radio" value="promote" x-model="mode" class="sr-only"> Naik / Pindah</label>
                <label class="flex cursor-pointer items-center justify-center rounded-xl p-2.5 text-sm font-semibold ring-1 ring-slate-200 dark:ring-white/10" :class="mode === 'graduate' ? 'bg-emerald-50 !ring-2 !ring-emerald-500 text-emerald-700 dark:bg-emerald-500/10' : ''"><input type="radio" value="graduate" x-model="mode" class="sr-only"> Luluskan</label>
            </div>
            <div x-show="mode === 'promote'"><label class="label">Kelas Tujuan</label>
                <select name="target_id" class="input" :disabled="mode !== 'promote'"><option value="">— Pilih kelas tujuan —</option>@foreach ($targets as $t)<option value="{{ $t->id }}">{{ $t->name }} (TA {{ $t->year?->name }})</option>@endforeach</select>@error('target_id')<p class="error-text">{{ $message }}</p>@enderror</div>
            <div x-show="mode === 'graduate'" x-cloak><label class="label">Tahun Kelulusan</label><input name="graduation_year" type="number" class="input" value="{{ date('Y') }}" :disabled="mode !== 'graduate'">
                @if ((int) $item->grade !== 12)<p class="hint text-amber-600">Kelulusan hanya berlaku untuk kelas XII.</p>@endif</div>
            @error('students')<p class="error-text">{{ $message }}</p>@enderror
            <button class="btn btn-primary w-full" :disabled="picked.length === 0"><x-icon name="arrow-right" class="size-4" /> <span x-text="mode === 'promote' ? 'Pindahkan / Naikkan' : 'Luluskan Siswa'"></span></button>
            <p class="hint">Kapasitas kelas tujuan dicek otomatis. Siswa yang lulus otomatis tercatat sebagai alumni.</p>
        </div>
    </div>
    @endif
</div>
</form>
</div>
@endsection
