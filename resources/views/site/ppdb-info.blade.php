@extends('layouts.site')
@section('title', 'PPDB Online')
@section('meta_description', 'Informasi Penerimaan Peserta Didik Baru (PPDB) online '.setting('school_name').': jadwal, jalur, kuota, persyaratan, dan cara mendaftar.')

@section('content')
@include('site._hero', ['title' => 'PPDB Online '.($year ? $year->name : ''), 'subtitle' => setting('ppdb_info'), 'crumb' => 'PPDB'])
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    {{-- CTA --}}
    <div class="relative z-10 -mt-8 grid gap-4 md:grid-cols-3">
        <div class="card flex flex-col p-6 shadow-xl md:col-span-2">
            @if ($open)
                <x-badge tone="emerald" dot class="self-start">Pendaftaran DIBUKA — {{ $open->name }}</x-badge>
                <p class="mt-3 text-slate-600 dark:text-slate-300">Ditutup pada <b>{{ tgl($open->end_date, 'l, d F Y') }}</b>. Biaya pendaftaran <b>{{ $open->registration_fee > 0 ? rupiah($open->registration_fee) : 'Gratis' }}</b>.</p>
                <div class="mt-5 flex flex-wrap gap-3"><a href="{{ route('ppdb.register') }}" class="btn btn-primary !px-6 !py-3">Buat Akun & Daftar <x-icon name="arrow-right" class="size-4" /></a>
                    @guest<a href="{{ route('login') }}" class="btn btn-secondary !px-6 !py-3">Sudah punya akun? Masuk</a>@endguest
                    @auth<a href="{{ auth()->user()->homeUrl() }}" class="btn btn-secondary !px-6 !py-3">Buka Portal</a>@endauth</div>
            @else
                <x-badge tone="slate" dot class="self-start">Pendaftaran sedang tidak dibuka</x-badge>
                <p class="mt-3 text-slate-600 dark:text-slate-300">Pantau jadwal gelombang berikutnya di bawah ini. Pendaftar yang sudah memiliki akun tetap dapat masuk ke portal.</p>
                <div class="mt-5 flex flex-wrap gap-3"><a href="{{ route('login') }}" class="btn btn-secondary">Masuk Portal Pendaftar</a></div>
            @endif
        </div>
        <div class="card flex flex-col justify-between bg-gradient-to-br from-emerald-600 to-teal-600 p-6 text-white shadow-xl"><div><x-icon name="megaphone" class="size-8" /><p class="mt-3 text-xl font-bold">Cek Hasil Seleksi</p><p class="mt-1 text-sm text-emerald-50/90">Masukkan nomor pendaftaran dan tanggal lahir.</p></div><a href="{{ route('ppdb.result') }}" class="btn mt-4 !bg-white text-emerald-800">Cek Sekarang</a></div>
    </div>

    {{-- Alur --}}
    <section class="pt-20"><div class="mx-auto max-w-2xl text-center"><span class="section-eyebrow">Alur Pendaftaran</span><h2 class="section-title">Mendaftar dalam 6 Langkah</h2></div>
        <ol class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach ([['user-plus', 'Buat Akun', 'Daftar dengan email & nomor HP aktif.'], ['file-pen-line', 'Isi Formulir', 'Lengkapi data diri, sekolah asal, orang tua, dan pilihan jurusan.'], ['upload', 'Unggah Dokumen', 'Unggah berkas persyaratan (JPG/PNG/PDF).'], ['wallet', 'Bayar & Kirim', 'Transfer biaya pendaftaran, unggah bukti, lalu kirim.'], ['clipboard-check', 'Verifikasi & Seleksi', 'Panitia memeriksa berkas dan menyeleksi sesuai kuota.'], ['party-popper', 'Pengumuman & Daftar Ulang', 'Cek hasil, lalu lakukan daftar ulang bila diterima.']] as $i => [$ic, $t, $d])
                <li class="card relative p-6"><span class="absolute top-4 right-5 text-5xl font-black text-emerald-100 dark:text-emerald-500/10">{{ $i + 1 }}</span>
                    <span class="tone-emerald tile tile-solid size-12 rounded-2xl"><x-icon :name="$ic" class="size-6" /></span><h3 class="mt-4 font-bold text-slate-900 dark:text-white">{{ $t }}</h3><p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $d }}</p></li>
            @endforeach
        </ol></section>

    {{-- Jadwal --}}
    <section class="pt-20"><div class="mx-auto max-w-2xl text-center"><span class="section-eyebrow">Jadwal</span><h2 class="section-title">Gelombang Pendaftaran</h2></div>
        <div class="mt-10 grid gap-5 md:grid-cols-2">
            @forelse ($batches as $b)
                <div class="card card-pad"><div class="flex items-start justify-between gap-3"><div><h3 class="text-xl font-bold text-slate-900 dark:text-white">{{ $b->name }}</h3><p class="text-sm text-slate-500">TA {{ $b->year?->name }}</p></div><x-badge :tone="$b->phaseTone()" dot>{{ $b->phase() }}</x-badge></div>
                    <dl class="mt-5 space-y-3 text-sm">
                        @foreach ([['Pendaftaran', tgl($b->start_date, 'd M Y').' – '.tgl($b->end_date, 'd M Y')], ['Pengumuman', $b->announcement_date ? tgl($b->announcement_date, 'd F Y') : 'Menyusul'], ['Daftar Ulang', $b->reregistration_start ? tgl($b->reregistration_start, 'd M').' – '.tgl($b->reregistration_end, 'd M Y') : 'Menyusul'], ['Biaya Pendaftaran', $b->registration_fee > 0 ? rupiah($b->registration_fee) : 'Gratis'], ['Biaya Daftar Ulang', $b->reregistration_fee > 0 ? rupiah($b->reregistration_fee) : 'Gratis']] as [$l, $v])
                            <div class="flex justify-between gap-4 border-b border-slate-100 pb-2 last:border-0 dark:border-white/10"><dt class="text-slate-500">{{ $l }}</dt><dd class="text-right font-semibold text-slate-900 dark:text-white">{{ $v }}</dd></div>@endforeach
                    </dl></div>
            @empty<div class="card md:col-span-2"><x-empty icon="calendar-range" title="Jadwal belum diumumkan" /></div>@endforelse
        </div></section>

    {{-- Jalur --}}
    <section class="pt-20"><div class="mx-auto max-w-2xl text-center"><span class="section-eyebrow">Jalur Seleksi</span><h2 class="section-title">Pilih Jalur Pendaftaran</h2></div>
        <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($tracks as $t)
                <div class="card card-pad"><span class="tone-emerald tile size-11 rounded-xl"><x-icon name="route" class="size-5" /></span><h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ $t->name }}</h3><p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $t->description }}</p>
                    @if ($t->requirements)<ul class="mt-3 space-y-1.5 text-sm">@foreach (array_filter(preg_split('/\r?\n/', $t->requirements)) as $r)<li class="flex gap-2 text-slate-600 dark:text-slate-300"><x-icon name="circle-check" class="mt-0.5 size-4 shrink-0 text-emerald-500" /> {{ $r }}</li>@endforeach</ul>@endif</div>
            @endforeach
        </div></section>

    {{-- Kuota --}}
    <section class="pt-20"><div class="mx-auto max-w-2xl text-center"><span class="section-eyebrow">Daya Tampung</span><h2 class="section-title">Kuota per Jurusan</h2></div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($byMajor as $m)
                <div class="tone-{{ $m['major']->color }} card card-pad text-center"><span class="tile tile-solid mx-auto size-12 rounded-2xl"><x-icon :name="$m['major']->icon" class="size-6" /></span><h3 class="mt-3 font-bold text-slate-900 dark:text-white">{{ $m['major']->name }}</h3>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $m['left'] }}<span class="text-base font-semibold text-slate-400"> / {{ $m['quota'] }}</span></p><p class="text-xs text-slate-500">kursi tersisa</p>
                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10"><div class="h-full rounded-full" style="width: {{ $m['quota'] > 0 ? round(($m['quota'] - $m['left']) / $m['quota'] * 100) : 0 }}%; background: var(--tone-solid)"></div></div></div>
            @endforeach
        </div></section>

    {{-- Dokumen --}}
    <section class="pt-20"><div class="grid gap-8 lg:grid-cols-2">
        <div><span class="section-eyebrow">Persyaratan</span><h2 class="section-title">Dokumen yang Disiapkan</h2>
            <ul class="mt-6 space-y-3">@foreach ($documents as $d)<li class="card flex items-start gap-3 p-4"><x-icon name="{{ $d->is_required ? 'circle-check' : 'circle' }}" class="mt-0.5 size-5 shrink-0 {{ $d->is_required ? 'text-emerald-500' : 'text-slate-300' }}" /><div><p class="font-semibold text-slate-900 dark:text-white">{{ $d->name }} <span class="text-xs font-normal text-slate-400">{{ $d->is_required ? '(wajib)' : '(opsional)' }}</span></p><p class="text-xs text-slate-500">{{ $d->description }}@if ($d->track) · khusus {{ $d->track->name }}@endif</p></div></li>@endforeach</ul></div>
        <div><span class="section-eyebrow">Pembayaran</span><h2 class="section-title">Rekening Resmi Sekolah</h2><p class="mt-3 text-slate-500">Pembayaran dilakukan dengan transfer manual. Tidak ada pembayaran lewat pihak lain. Unggah bukti transfer pada portal pendaftar.</p>
            <div class="mt-6 space-y-3">@forelse ($banks as $b)<div class="rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 p-5 ring-1 ring-emerald-100 dark:from-emerald-500/10 dark:to-teal-500/5 dark:ring-emerald-500/20"><p class="text-xs font-bold tracking-wider text-emerald-700 uppercase dark:text-emerald-300">{{ $b->bank_name }}</p><p class="font-mono text-2xl font-extrabold text-slate-900 dark:text-white">{{ $b->account_number }}</p><p class="text-sm text-slate-600 dark:text-slate-300">a.n. {{ $b->account_holder }}</p></div>@empty<p class="text-sm text-slate-500">Informasi rekening akan diumumkan.</p>@endforelse</div></div>
    </div></section>
</div>
@endsection
