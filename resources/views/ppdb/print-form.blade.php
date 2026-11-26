<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Pendaftaran {{ $a->registration_no }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 py-6 text-[13px] print:bg-white print:py-0">
@php
    $row = fn ($l, $v) => '<tr><td class="w-44 py-1 pr-3 align-top text-slate-500">'.e($l).'</td><td class="py-1 align-top font-medium">'.($v !== null && $v !== '' ? e($v) : '—').'</td></tr>';
@endphp
<div class="no-print mx-auto mb-4 flex max-w-3xl justify-end gap-2 px-4">
    <button onclick="window.print()" class="btn btn-primary"><x-icon name="printer" class="size-4" /> Cetak / Simpan PDF</button>
</div>
<div class="print-sheet max-w-3xl p-8 shadow-xl">
    <div class="flex items-center gap-4 border-b-[3px] border-emerald-600 pb-4">
        @if (setting('logo'))<img src="{{ upload_url(setting('logo')) }}" class="size-16 object-contain" alt="">@else<span class="flex size-16 items-center justify-center rounded-2xl bg-emerald-600 text-white"><x-icon name="graduation-cap" class="size-9" /></span>@endif
        <div class="flex-1 text-center">
            <p class="text-xs font-semibold tracking-widest text-emerald-700 uppercase">Penerimaan Peserta Didik Baru TA {{ $a->year?->name }}</p>
            <h1 class="text-xl font-extrabold uppercase">{{ setting('school_name') }}</h1>
            <p class="text-xs text-slate-600">{{ setting('school_address') }} · Telp. {{ setting('school_phone') }}</p>
        </div>
    </div>

    <h2 class="mt-5 text-center text-base font-bold tracking-wide uppercase underline">Formulir / Bukti Pendaftaran</h2>
    <div class="mt-4 flex items-start justify-between gap-6">
        <div class="flex-1">
            <p class="text-xs text-slate-500">Nomor Pendaftaran</p>
            <p class="font-mono text-2xl font-extrabold tracking-wider text-emerald-700">{{ $a->registration_no ?: 'DRAFT' }}</p>
            <div class="mt-2 w-60">{!! \App\Support\Barcode::svg($a->registration_no ?: 'DRAFT', 38, 1.3, false) !!}</div>
        </div>
        <div class="flex h-36 w-28 items-center justify-center overflow-hidden rounded-lg border border-slate-300 bg-slate-50 text-center text-[11px] text-slate-400">
            @if ($a->photoUrl())<img src="{{ $a->photoUrl() }}" class="size-full object-cover" alt="">@else Pas foto<br>3 × 4 @endif
        </div>
    </div>

    <h3 class="mt-5 mb-1 bg-emerald-50 px-3 py-1 text-xs font-bold tracking-wider text-emerald-800 uppercase">A. Data Pendaftar</h3>
    <table class="w-full">
        {!! $row('Nama Lengkap', $a->full_name) !!}{!! $row('NISN / NIK', ($a->nisn ?: '—').' / '.($a->nik ?: '—')) !!}{!! $row('Jenis Kelamin', gender_label($a->gender)) !!}
        {!! $row('Tempat, Tanggal Lahir', ($a->birth_place ?? '').($a->birth_date ? ', '.tgl($a->birth_date, 'd F Y') : '')) !!}{!! $row('Agama', $a->religion) !!}
        {!! $row('Alamat', trim($a->address.' '.$a->village.' '.$a->district.' '.$a->city)) !!}{!! $row('No. HP', $a->phone) !!}{!! $row('Email', $a->email) !!}
    </table>
    <h3 class="mt-4 mb-1 bg-emerald-50 px-3 py-1 text-xs font-bold tracking-wider text-emerald-800 uppercase">B. Sekolah Asal & Pilihan</h3>
    <table class="w-full">
        {!! $row('Asal Sekolah', $a->school_origin) !!}{!! $row('Tahun Lulus', $a->school_grad_year) !!}{!! $row('Rata-rata Rapor', $a->avg_score) !!}
        {!! $row('Jalur Pendaftaran', $a->track?->name) !!}{!! $row('Pilihan Jurusan 1', $a->major?->name) !!}{!! $row('Pilihan Jurusan 2', $a->major2?->name) !!}
        {!! $row('Prestasi', $a->achievement_title ? $a->achievement_title.' ('.$a->levelLabel().')' : null) !!}
    </table>
    <h3 class="mt-4 mb-1 bg-emerald-50 px-3 py-1 text-xs font-bold tracking-wider text-emerald-800 uppercase">C. Orang Tua / Wali</h3>
    <table class="w-full">
        {!! $row('Nama Ayah / Pekerjaan', ($a->father_name ?: '—').' / '.($a->father_job ?: '—')) !!}{!! $row('Nama Ibu / Pekerjaan', ($a->mother_name ?: '—').' / '.($a->mother_job ?: '—')) !!}{!! $row('No. HP Orang Tua', $a->parent_phone) !!}
    </table>
    <h3 class="mt-4 mb-1 bg-emerald-50 px-3 py-1 text-xs font-bold tracking-wider text-emerald-800 uppercase">D. Kelengkapan Dokumen</h3>
    <ul class="grid grid-cols-2 gap-x-6 gap-y-0.5 px-1">
        @foreach ($a->documents as $d)<li>☑ {{ $d->type?->name }} <span class="text-slate-400">({{ $d->statusLabel() }})</span></li>@endforeach
        @if ($a->documents->isEmpty())<li class="text-slate-400">Belum ada dokumen diunggah.</li>@endif
    </ul>

    <div class="mt-8 grid grid-cols-2 gap-8 text-center">
        <div><p>Pendaftar,</p><div class="h-20"></div><p class="font-semibold underline">{{ $a->full_name }}</p></div>
        <div><p>{{ setting('school_city') }}, {{ tgl($a->submitted_at ?? now(), 'd F Y') }}<br>Panitia PPDB,</p><div class="h-14"></div><p class="font-semibold underline">(................................)</p></div>
    </div>
    <p class="mt-6 border-t border-dashed pt-2 text-center text-[11px] text-slate-500">Simpan bukti ini. Pantau status pendaftaran melalui portal pendaftar di {{ url('/') }}. Dicetak {{ now()->translatedFormat('d F Y H:i') }}.</p>
</div>
</body>
</html>
