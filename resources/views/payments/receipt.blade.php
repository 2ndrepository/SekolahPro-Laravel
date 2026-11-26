<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuitansi {{ $p->receipt_no }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 py-8 print:bg-white print:py-0">
<div class="no-print mx-auto mb-4 flex max-w-3xl justify-end px-4"><button onclick="window.print()" class="btn btn-primary"><x-icon name="printer" class="size-4" /> Cetak / Simpan PDF</button></div>
<div class="print-sheet max-w-3xl p-10 shadow-xl">
    <div class="flex items-center gap-4 border-b-[3px] border-emerald-600 pb-4">
        @if (setting('logo'))<img src="{{ upload_url(setting('logo')) }}" class="size-14 object-contain" alt="">@else<span class="flex size-14 items-center justify-center rounded-2xl bg-emerald-600 text-white"><x-icon name="graduation-cap" class="size-8" /></span>@endif
        <div class="flex-1"><h1 class="text-lg font-extrabold uppercase">{{ setting('school_name') }}</h1><p class="text-xs text-slate-600">{{ setting('school_address') }} · {{ setting('school_phone') }}</p></div>
        <div class="text-right"><p class="text-2xl font-black tracking-wider text-emerald-700">KUITANSI</p><p class="font-mono text-sm font-semibold">{{ $p->receipt_no }}</p></div>
    </div>

    <table class="mt-8 w-full text-sm">
        <tr><td class="w-44 py-2 text-slate-500">Telah terima dari</td><td class="py-2 font-semibold">: {{ $p->sender_name ?: $p->payerName() }}</td></tr>
        <tr><td class="py-2 text-slate-500">Atas pembayaran</td><td class="py-2 font-semibold">: {{ $p->type?->name }} — {{ $p->description }}</td></tr>
        <tr><td class="py-2 text-slate-500">Peruntukan</td><td class="py-2">: {{ $p->payerName() }} ({{ $p->payerRef() }})</td></tr>
        <tr><td class="py-2 text-slate-500">No. Tagihan</td><td class="py-2 font-mono">: {{ $p->invoice_no }}</td></tr>
        <tr><td class="py-2 text-slate-500">Metode</td><td class="py-2">: {{ \App\Models\Payment::METHODS[$p->method] ?? '—' }}@if ($p->bank) — {{ $p->bank->bank_name }}@endif</td></tr>
        <tr><td class="py-2 align-top text-slate-500">Terbilang</td><td class="py-2 font-semibold italic">: # {{ ucfirst(terbilang($p->amount)) }} rupiah #</td></tr>
    </table>

    <div class="mt-6 flex items-end justify-between gap-6">
        <div class="rounded-xl border-2 border-emerald-600 px-6 py-3"><p class="text-xs text-slate-500">Jumlah</p><p class="text-3xl font-extrabold text-emerald-700">{{ rupiah($p->amount) }}</p></div>
        <div class="text-center text-sm">
            <p>{{ setting('school_city') }}, {{ tgl($p->paid_at ?? now(), 'd F Y') }}</p>
            <p>Bendahara,</p>
            <div class="h-16"></div>
            <p class="font-semibold underline">{{ $p->verifier?->name ?? '(................................)' }}</p>
        </div>
    </div>
    <div class="mt-8 flex items-center justify-between gap-4 border-t border-dashed pt-3">
        <div class="w-48">{!! \App\Support\Barcode::svg($p->receipt_no, 30, 1.2, false) !!}</div>
        <p class="text-[11px] text-slate-500">Kuitansi ini sah tanpa tanda tangan basah apabila nomor tercatat pada sistem. Dicetak {{ now()->translatedFormat('d F Y H:i') }}.</p>
    </div>
</div>
</body>
</html>
