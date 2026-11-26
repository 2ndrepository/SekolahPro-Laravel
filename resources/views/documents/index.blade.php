@extends('layouts.app')
@section('title', 'Cetak Dokumen')

@section('content')
<div x-data="{ type: '{{ old('type', 'active') }}', kinds: @js(collect($types)->map(fn ($t) => $t[1])) , get who() { return this.kinds[this.type] } }">
<x-page-header title="Cetak Dokumen" subtitle="Terbitkan surat keterangan bernomor otomatis dan cetak kartu pelajar. Setiap dokumen tercatat pada register." />

<div class="grid gap-6 lg:grid-cols-3">
    <form method="POST" action="{{ route('documents.issue') }}" class="card card-pad space-y-4">@csrf
        <h3 class="card-title">Terbitkan Surat</h3>
        <div><label class="label">Jenis Dokumen</label>
            <select name="type" x-model="type" class="input">@foreach ($types as $k => $t)<option value="{{ $k }}">{{ $t[0] }}</option>@endforeach</select></div>
        <div x-show="who === 'student'"><label class="label">Siswa</label><select name="student_id" class="input"><option value="">— Pilih siswa —</option>@foreach ($students as $s)<option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->name }} ({{ $s->nis }}) {{ $s->status === 'graduated' ? '· Lulus' : '' }}</option>@endforeach</select>@error('student_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div x-show="who === 'teacher'" x-cloak><label class="label">Guru / Staf</label><select name="teacher_id" class="input"><option value="">— Pilih —</option>@foreach ($teachers as $t)<option value="{{ $t->id }}" @selected(old('teacher_id') == $t->id)>{{ $t->name }}</option>@endforeach</select>@error('teacher_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div><label class="label">Tanggal Surat</label><input type="date" name="issued_at" value="{{ old('issued_at', date('Y-m-d')) }}" class="input"></div>
        <div><label class="label">Keperluan (opsional)</label><input name="purpose" value="{{ old('purpose') }}" class="input" placeholder="Contoh: persyaratan beasiswa"></div>
        <button class="btn btn-primary w-full"><x-icon name="printer" class="size-4" /> Terbitkan & Cetak</button>
    </form>

    <div class="space-y-6 lg:col-span-2">
        <form method="GET" action="{{ route('documents.class-cards') }}" target="_blank" class="card card-pad flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1"><h3 class="card-title mb-3">Cetak Kartu Pelajar Satu Kelas</h3><select name="classroom_id" class="input" required><option value="">— Pilih kelas —</option>@foreach ($classrooms as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <button class="btn btn-secondary"><x-icon name="id-card" class="size-4" /> Cetak Kartu</button>
        </form>

        <div class="card">
            <div class="p-5 pb-3"><h3 class="card-title">Register Dokumen Terbit</h3></div>
            <div class="table-wrap"><table class="table">
                <thead><tr><th>Nomor</th><th>Dokumen</th><th>Untuk</th><th>Tanggal</th><th class="text-right">Cetak</th></tr></thead>
                <tbody>@forelse ($items as $d)
                    <tr><td class="font-mono text-xs font-semibold">{{ $d->number }}</td><td>{{ $d->title }}</td><td>{{ $d->student?->name ?? $d->teacher?->name }}</td><td class="whitespace-nowrap text-slate-500">{{ tgl($d->issued_at) }}<p class="text-xs">oleh {{ $d->issuer?->name }}</p></td>
                        <td class="text-right"><a href="{{ route('documents.print', $d->id) }}" target="_blank" class="btn-icon"><x-icon name="printer" class="size-4" /></a></td></tr>
                @empty<tr><td colspan="5"><x-empty icon="printer" title="Belum ada dokumen terbit" /></td></tr>@endforelse</tbody></table></div>
            {{ $items->links() }}
        </div>
    </div>
</div>
</div>
@endsection
