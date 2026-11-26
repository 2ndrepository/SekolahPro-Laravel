@extends('layouts.site')
@section('title', 'Cek Hasil PPDB')
@section('meta_description', 'Cek hasil seleksi PPDB '.setting('school_name').' menggunakan nomor pendaftaran dan tanggal lahir.')

@section('content')
@include('site._hero', ['title' => 'Cek Hasil Seleksi PPDB', 'subtitle' => 'Masukkan nomor pendaftaran dan tanggal lahir sesuai formulir.', 'crumb' => 'Hasil PPDB'])
<div class="mx-auto max-w-2xl px-4 py-14 sm:px-6">
    <form method="POST" action="{{ route('ppdb.result.check') }}" class="card card-pad space-y-4">@csrf
        <x-input name="registration_no" label="Nomor Pendaftaran" placeholder="PPDB-2026-0001" class="font-mono uppercase" required :value="old('registration_no')" />
        <x-input name="birth_date" type="date" label="Tanggal Lahir" required :value="old('birth_date')" />
        <button class="btn btn-primary w-full !py-3"><x-icon name="search" class="size-4" /> Cek Hasil</button>
    </form>

    @if ($result)
        @php $a = $result; $st = $announced ? $a->status : 'verified'; @endphp
        <div class="card card-pad mt-6 text-center animate-fade-up">
            <p class="font-mono text-sm text-slate-500">{{ $a->registration_no }}</p>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">{{ $a->full_name }}</h2>
            <p class="text-sm text-slate-500">{{ $a->track?->name }} · {{ $a->major?->name }}</p>
            @if (! $announced && in_array($a->status, ['accepted', 'waitlist', 'declined', 'verified']))
                <div class="mt-6 rounded-2xl bg-sky-50 p-6 dark:bg-sky-500/10"><x-icon name="clock" class="mx-auto size-10 text-sky-500" /><p class="mt-2 text-lg font-bold text-sky-800 dark:text-sky-200">Hasil belum diumumkan</p><p class="text-sm text-sky-700 dark:text-sky-300">Pengumuman dijadwalkan {{ $a->batch?->announcement_date ? tgl($a->batch->announcement_date, 'd F Y') : 'pada tanggal yang akan diinformasikan' }}.</p></div>
            @elseif (in_array($a->status, ['accepted', 'enrolled']))
                <div class="mt-6 rounded-2xl bg-emerald-50 p-6 dark:bg-emerald-500/10"><x-icon name="party-popper" class="mx-auto size-12 text-emerald-500" /><p class="mt-2 text-2xl font-extrabold text-emerald-700 dark:text-emerald-300">SELAMAT, ANDA DITERIMA!</p><p class="text-sm text-emerald-800 dark:text-emerald-200">Silakan masuk ke portal pendaftar untuk melakukan daftar ulang.</p><a href="{{ route('login') }}" class="btn btn-primary mt-4">Masuk Portal</a></div>
            @elseif ($a->status === 'waitlist')
                <div class="mt-6 rounded-2xl bg-orange-50 p-6 dark:bg-orange-500/10"><x-icon name="clock" class="mx-auto size-10 text-orange-500" /><p class="mt-2 text-xl font-bold text-orange-800 dark:text-orange-200">Daftar Cadangan</p><p class="text-sm text-orange-700 dark:text-orange-300">Panitia akan menghubungi bila ada kursi yang tersedia.</p></div>
            @elseif ($a->status === 'declined')
                <div class="mt-6 rounded-2xl bg-slate-100 p-6 dark:bg-white/5"><x-icon name="circle-x" class="mx-auto size-10 text-slate-400" /><p class="mt-2 text-xl font-bold text-slate-700 dark:text-slate-200">Belum Diterima</p><p class="text-sm text-slate-500">Terima kasih telah mendaftar. Tetap semangat!</p></div>
            @else
                <div class="mt-6"><x-badge :tone="$a->statusTone()" dot class="!px-4 !py-2 !text-sm">{{ $a->statusLabel() }}</x-badge></div>
            @endif
        </div>
    @endif
</div>
@endsection
