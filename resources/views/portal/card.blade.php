<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu Peserta {{ $a->registration_no }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 py-10 print:bg-white print:py-0">
<div class="no-print mx-auto mb-4 flex max-w-xl justify-end px-4"><button onclick="window.print()" class="btn btn-primary"><x-icon name="printer" class="size-4" /> Cetak / Simpan PDF</button></div>
<div class="mx-auto w-[34rem] max-w-full overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-slate-200 print:shadow-none">
    <div class="relative bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 px-6 py-5 text-white">
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-40"></div>
        <div class="relative flex items-center gap-4">
            @if (setting('logo'))<img src="{{ upload_url(setting('logo')) }}" class="size-14 rounded-xl bg-white object-contain p-1" alt="">@else<span class="flex size-14 items-center justify-center rounded-xl bg-white/20"><x-icon name="graduation-cap" class="size-8" /></span>@endif
            <div><p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-emerald-100">Kartu Peserta Seleksi PPDB</p><p class="text-xl font-extrabold">{{ setting('school_name') }}</p><p class="text-xs text-emerald-100">Tahun Ajaran {{ $a->year?->name }} · {{ $a->batch?->name }}</p></div>
        </div>
    </div>
    <div class="flex gap-5 p-6">
        <div class="h-40 w-32 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
            @if ($a->photoUrl())<img src="{{ $a->photoUrl() }}" class="size-full object-cover" alt="">@else<div class="flex size-full items-center justify-center text-xs text-slate-400">Pas foto</div>@endif
        </div>
        <div class="min-w-0 flex-1 text-sm">
            <p class="text-[11px] tracking-wide text-slate-500 uppercase">No. Pendaftaran</p><p class="font-mono text-2xl font-extrabold text-emerald-700">{{ $a->registration_no }}</p>
            <p class="mt-3 text-[11px] tracking-wide text-slate-500 uppercase">Nama</p><p class="text-lg font-bold leading-tight text-slate-900">{{ $a->full_name }}</p>
            <div class="mt-3 grid grid-cols-2 gap-3">
                <div><p class="text-[11px] text-slate-500 uppercase">NISN</p><p class="font-medium">{{ $a->nisn ?: '—' }}</p></div>
                <div><p class="text-[11px] text-slate-500 uppercase">Jalur</p><p class="font-medium">{{ $a->track?->name }}</p></div>
                <div class="col-span-2"><p class="text-[11px] text-slate-500 uppercase">Pilihan Jurusan</p><p class="font-medium">{{ $a->major?->name }}</p></div>
            </div>
        </div>
    </div>
    <div class="border-t border-dashed border-slate-300 px-6 py-4">
        <div class="mx-auto w-72">{!! \App\Support\Barcode::svg($a->registration_no, 44, 1.5, true) !!}</div>
        <p class="mt-2 text-center text-[11px] text-slate-500">Bawa kartu ini beserta berkas asli saat mengikuti tahapan seleksi / daftar ulang.</p>
    </div>
</div>
</body>
</html>
