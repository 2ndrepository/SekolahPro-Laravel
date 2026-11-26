<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Penerimaan {{ $a->registration_no }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 py-8 print:bg-white print:py-0">
<div class="no-print mx-auto mb-4 flex max-w-3xl justify-end px-4"><button onclick="window.print()" class="btn btn-primary"><x-icon name="printer" class="size-4" /> Cetak / Simpan PDF</button></div>
<div class="print-sheet max-w-3xl p-12 text-[14px] leading-relaxed shadow-xl">
    <div class="flex items-center gap-4 border-b-[3px] border-double border-slate-800 pb-3">
        @if (setting('logo'))<img src="{{ upload_url(setting('logo')) }}" class="size-16 object-contain" alt="">@else<span class="flex size-16 items-center justify-center rounded-2xl bg-emerald-600 text-white"><x-icon name="graduation-cap" class="size-9" /></span>@endif
        <div class="flex-1 text-center"><p class="text-lg font-extrabold uppercase">{{ setting('school_name') }}</p><p class="text-xs">NPSN {{ setting('school_npsn') }} · Akreditasi {{ setting('school_accreditation') }}</p><p class="text-xs">{{ setting('school_address') }}<br>Telp. {{ setting('school_phone') }} · {{ setting('school_email') }}</p></div>
    </div>
    <div class="mt-6 text-center"><p class="text-base font-bold underline uppercase">Surat Keterangan Diterima</p><p>Nomor: {{ str_pad($a->id, 4, '0', STR_PAD_LEFT) }}/PPDB/{{ substr($a->year?->name, 0, 4) }}</p></div>
    <p class="mt-6">Kepala {{ setting('school_name') }} menerangkan bahwa:</p>
    <table class="mt-3 ml-6">
        <tr><td class="w-44 py-0.5">Nama</td><td>: <b>{{ $a->full_name }}</b></td></tr>
        <tr><td class="py-0.5">No. Pendaftaran</td><td>: {{ $a->registration_no }}</td></tr>
        <tr><td class="py-0.5">NISN</td><td>: {{ $a->nisn ?: '—' }}</td></tr>
        <tr><td class="py-0.5">Tempat, Tgl Lahir</td><td>: {{ $a->birth_place }}, {{ $a->birth_date ? tgl($a->birth_date, 'd F Y') : '—' }}</td></tr>
        <tr><td class="py-0.5">Asal Sekolah</td><td>: {{ $a->school_origin }}</td></tr>
    </table>
    <p class="mt-4 text-justify">dinyatakan <b>DITERIMA</b> sebagai peserta didik baru Tahun Pelajaran <b>{{ $a->year?->name }}</b> pada program <b>{{ $a->major?->name }}</b> melalui jalur <b>{{ $a->track?->name }}</b>.</p>
    <p class="mt-3 text-justify">Calon peserta didik wajib melakukan <b>daftar ulang</b> paling lambat <b>{{ $a->batch?->reregistration_end ? tgl($a->batch->reregistration_end, 'd F Y') : 'sesuai jadwal yang ditetapkan' }}</b> dengan membawa berkas asli, bukti pembayaran daftar ulang, dan surat ini. Apabila melewati batas waktu tanpa keterangan, penerimaan dianggap gugur dan kursi dapat diberikan kepada calon cadangan.</p>
    <p class="mt-3">Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
    <div class="mt-10 ml-auto w-64 text-center"><p>{{ setting('school_city') }}, {{ tgl($a->batch?->announced_at ?? now(), 'd F Y') }}</p><p>Kepala Sekolah,</p><div class="h-20"></div><p class="font-bold underline">{{ setting('headmaster_name') }}</p><p class="text-xs">NIP {{ setting('headmaster_nip') }}</p></div>
</div>
</body>
</html>
