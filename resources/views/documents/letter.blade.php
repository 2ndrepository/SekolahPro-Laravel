<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $doc->number }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 py-8 print:bg-white print:py-0">
@php $s = $doc->student; $t = $doc->teacher; @endphp
<div class="no-print mx-auto mb-4 flex max-w-3xl justify-end px-4"><button onclick="window.print()" class="btn btn-primary"><x-icon name="printer" class="size-4" /> Cetak / Simpan PDF</button></div>
<div class="print-sheet max-w-3xl p-12 text-[14px] leading-relaxed shadow-xl">
    <div class="flex items-center gap-4 border-b-[3px] border-double border-slate-800 pb-3">
        @if (setting('logo'))<img src="{{ upload_url(setting('logo')) }}" class="size-16 object-contain" alt="">@else<span class="flex size-16 items-center justify-center rounded-2xl bg-emerald-600 text-white"><x-icon name="graduation-cap" class="size-9" /></span>@endif
        <div class="flex-1 text-center"><p class="text-lg font-extrabold uppercase">{{ setting('school_name') }}</p><p class="text-xs">NPSN {{ setting('school_npsn') }} · Akreditasi {{ setting('school_accreditation') }}</p><p class="text-xs">{{ setting('school_address') }}<br>Telp. {{ setting('school_phone') }} · {{ setting('school_email') }}</p></div>
    </div>

    @php $heading = ['active' => 'Surat Keterangan Siswa Aktif', 'graduate' => 'Surat Keterangan Lulus', 'teacher' => 'Surat Keterangan Mengajar', 'summon' => 'Surat Panggilan Orang Tua / Wali'][$doc->type]; @endphp
    <div class="mt-6 text-center"><p class="text-base font-bold underline uppercase">{{ $heading }}</p><p>Nomor: {{ $doc->number }}</p></div>

    @if ($doc->type === 'summon')
        <table class="mt-6"><tr><td class="w-28 py-0.5">Hal</td><td>: Pemanggilan orang tua / wali siswa</td></tr><tr><td class="py-0.5">Kepada</td><td>: Yth. Orang Tua / Wali dari <b>{{ $s->name }}</b></td></tr></table>
        <p class="mt-5">Dengan hormat,</p>
        <p class="mt-2 text-justify">Sehubungan dengan perkembangan putra/putri Bapak/Ibu, kami mengundang Bapak/Ibu untuk hadir ke sekolah guna membicarakan hal terkait {{ $purpose ?: 'perkembangan belajar dan kedisiplinan siswa' }}, pada:</p>
        <table class="mt-3 ml-6"><tr><td class="w-32 py-0.5">Siswa</td><td>: {{ $s->name }} (NIS {{ $s->nis }})</td></tr><tr><td class="py-0.5">Kelas</td><td>: {{ $s->classroom?->name ?? '—' }}</td></tr><tr><td class="py-0.5">Hari/Tanggal</td><td>: {{ tgl($doc->issued_at->copy()->addDays(3), 'l, d F Y') }}</td></tr><tr><td class="py-0.5">Pukul</td><td>: 08.00 WIB – selesai</td></tr><tr><td class="py-0.5">Tempat</td><td>: Ruang Bimbingan Konseling</td></tr></table>
        <p class="mt-4">Demikian undangan ini disampaikan, atas perhatian dan kehadiran Bapak/Ibu kami ucapkan terima kasih.</p>
    @elseif ($doc->type === 'teacher')
        <p class="mt-6">Kepala {{ setting('school_name') }} menerangkan bahwa:</p>
        <table class="mt-3 ml-6"><tr><td class="w-44 py-0.5">Nama</td><td>: <b>{{ $t->name }}</b></td></tr><tr><td class="py-0.5">NIP</td><td>: {{ $t->nip ?: '—' }}</td></tr><tr><td class="py-0.5">Jabatan</td><td>: {{ $t->position }}</td></tr><tr><td class="py-0.5">Mata Pelajaran</td><td>: {{ $t->subject ?: '—' }}</td></tr><tr><td class="py-0.5">Status Kepegawaian</td><td>: {{ \App\Models\Teacher::STATUSES[$t->employment_status] ?? $t->employment_status }}</td></tr></table>
        <p class="mt-4 text-justify">benar merupakan pendidik/tenaga kependidikan yang bertugas aktif di {{ setting('school_name') }}@if ($t->join_date) sejak {{ tgl($t->join_date, 'd F Y') }}@endif. Surat keterangan ini dibuat untuk {{ $purpose ?: 'dipergunakan sebagaimana mestinya' }}.</p>
    @else
        <p class="mt-6">Kepala {{ setting('school_name') }} menerangkan bahwa:</p>
        <table class="mt-3 ml-6"><tr><td class="w-44 py-0.5">Nama</td><td>: <b>{{ $s->name }}</b></td></tr><tr><td class="py-0.5">NIS / NISN</td><td>: {{ $s->nis }} / {{ $s->nisn ?: '—' }}</td></tr><tr><td class="py-0.5">Tempat, Tgl Lahir</td><td>: {{ $s->birth_place }}, {{ $s->birth_date ? tgl($s->birth_date, 'd F Y') : '—' }}</td></tr><tr><td class="py-0.5">Kelas / Jurusan</td><td>: {{ $s->classroom?->name ?? '—' }} / {{ $s->major?->name ?? '—' }}</td></tr><tr><td class="py-0.5">Nama Orang Tua</td><td>: {{ $s->father_name ?: $s->mother_name ?: '—' }}</td></tr></table>
        @if ($doc->type === 'active')
            <p class="mt-4 text-justify">adalah benar <b>siswa aktif</b> di {{ setting('school_name') }} pada tahun pelajaran {{ \App\Models\AcademicYear::current()?->name }}. Surat keterangan ini dibuat untuk {{ $purpose ?: 'dipergunakan sebagaimana mestinya' }}.</p>
        @else
            <p class="mt-4 text-justify">adalah benar <b>telah dinyatakan LULUS</b> dari {{ setting('school_name') }}. Surat keterangan ini berlaku sebagai pengganti sementara ijazah sampai ijazah asli diterbitkan, dan dibuat untuk {{ $purpose ?: 'dipergunakan sebagaimana mestinya' }}.</p>
        @endif
    @endif
    <p class="mt-3">Demikian surat ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>

    <div class="mt-10 ml-auto w-64 text-center"><p>{{ setting('school_city') }}, {{ tgl($doc->issued_at, 'd F Y') }}</p><p>Kepala Sekolah,</p><div class="h-20"></div><p class="font-bold underline">{{ setting('headmaster_name') }}</p><p class="text-xs">NIP {{ setting('headmaster_nip') }}</p></div>
    <div class="mt-8 w-40">{!! \App\Support\Barcode::svg(str_replace('/', '-', $doc->number), 26, 1, false) !!}</div>
</div>
</body>
</html>
