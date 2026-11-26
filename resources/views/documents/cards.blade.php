<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu Pelajar</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 py-8 print:bg-white print:py-0">
<div class="no-print mx-auto mb-5 flex max-w-4xl items-center justify-between px-4"><p class="text-sm text-slate-500">{{ $students->count() }} kartu · ukuran kartu ATM (85,6 × 54 mm) — cetak pada kertas A4 lalu gunting.</p><button onclick="window.print()" class="btn btn-primary"><x-icon name="printer" class="size-4" /> Cetak</button></div>
<div class="mx-auto grid max-w-4xl grid-cols-1 justify-items-center gap-6 px-4 sm:grid-cols-2 print:grid-cols-2 print:gap-4">
    @foreach ($students as $s)
        <div class="relative h-[216px] w-[342px] overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-slate-300 print:break-inside-avoid print:shadow-none" style="break-inside: avoid">
            <div class="relative flex h-[62px] items-center gap-2.5 bg-gradient-to-r from-emerald-700 to-teal-600 px-3 text-white">
                <div class="hero-pattern absolute inset-0 opacity-40"></div>
                @if (setting('logo'))<img src="{{ upload_url(setting('logo')) }}" class="relative size-9 rounded-lg bg-white object-contain p-0.5" alt="">@else<span class="relative flex size-9 items-center justify-center rounded-lg bg-white/20"><x-icon name="graduation-cap" class="size-5" /></span>@endif
                <div class="relative leading-tight"><p class="text-[9px] font-semibold tracking-[0.18em] uppercase text-emerald-100">Kartu Pelajar</p><p class="text-[13px] font-extrabold">{{ setting('school_name') }}</p></div>
            </div>
            <div class="flex gap-3 p-3">
                <div class="h-[86px] w-[68px] shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                    @if ($s->photoUrl())<img src="{{ $s->photoUrl() }}" class="size-full object-cover" alt="">@else<div class="flex size-full items-center justify-center bg-emerald-50 text-xl font-extrabold text-emerald-600">{{ $s->initials() }}</div>@endif
                </div>
                <div class="min-w-0 flex-1 text-[10px] leading-snug">
                    <p class="truncate text-[13px] font-extrabold text-slate-900">{{ $s->name }}</p>
                    <p class="mt-1 text-slate-500">NIS <b class="font-mono text-slate-800">{{ $s->nis }}</b></p>
                    <p class="text-slate-500">NISN <b class="font-mono text-slate-800">{{ $s->nisn ?: '—' }}</b></p>
                    <p class="text-slate-500">Kelas <b class="text-slate-800">{{ $s->classroom?->name ?? '—' }}</b></p>
                    <p class="truncate text-slate-500">TTL <b class="text-slate-800">{{ $s->birth_place }}, {{ $s->birth_date ? tgl($s->birth_date, 'd/m/Y') : '—' }}</b></p>
                </div>
            </div>
            <div class="absolute inset-x-3 bottom-2 flex items-end justify-between"><div class="w-36">{!! \App\Support\Barcode::svg($s->nis ?: 'NIS', 18, 1, false) !!}</div><p class="text-[8px] text-slate-400">Berlaku selama menjadi siswa</p></div>
        </div>
    @endforeach
</div>
</body>
</html>
