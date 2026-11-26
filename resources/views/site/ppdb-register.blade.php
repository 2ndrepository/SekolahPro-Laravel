@extends('layouts.site')
@section('title', 'Daftar Akun PPDB')

@section('content')
@include('site._hero', ['title' => 'Buat Akun PPDB', 'subtitle' => 'Langkah pertama pendaftaran peserta didik baru.', 'crumb' => 'Daftar'])
<div class="mx-auto max-w-2xl px-4 py-14 sm:px-6">
    @if (! $open)
        <div class="card"><x-empty icon="calendar-range" title="Pendaftaran belum/sudah tidak dibuka" :text="$next ? 'Gelombang berikutnya dibuka '.tgl($next->start_date, 'd F Y').'.' : 'Pantau halaman informasi PPDB untuk jadwal terbaru.'"><a href="{{ route('ppdb.info') }}" class="btn btn-primary">Lihat Informasi PPDB</a></x-empty></div>
    @else
        <div class="card card-pad">
            <p class="mb-5 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-900 dark:bg-emerald-500/10 dark:text-emerald-200">Anda mendaftar pada <b>{{ $open->name }}</b> (TA {{ $open->year?->name }}), ditutup {{ tgl($open->end_date, 'd F Y') }}. Gunakan email dan nomor HP yang aktif.</p>
            <form method="POST" action="{{ route('ppdb.register.store') }}" class="space-y-4" x-data="{ show: false }">@csrf
                <x-input name="name" label="Nama Lengkap Calon Peserta Didik" required autofocus />
                <div class="grid gap-4 sm:grid-cols-2"><x-input name="email" type="email" label="Email" required /><x-input name="phone" label="No. HP / WhatsApp" required placeholder="08xxxxxxxxxx" /></div>
                <div class="grid gap-4 sm:grid-cols-2"><x-input name="password" ::type="show ? 'text' : 'password'" label="Kata Sandi" required hint="Minimal 6 karakter." /><x-input name="password_confirmation" ::type="show ? 'text' : 'password'" label="Ulangi Kata Sandi" required /></div>
                <label class="flex items-center gap-2 text-xs text-slate-500"><input type="checkbox" class="check" x-model="show"> Tampilkan kata sandi</label>
                <label class="flex items-start gap-3 text-sm text-slate-600 dark:text-slate-300"><input type="checkbox" name="agree" value="1" class="check mt-0.5" @checked(old('agree'))> <span>Saya menyatakan seluruh data yang saya isikan benar dan dapat dipertanggungjawabkan. Data palsu dapat membatalkan penerimaan.</span></label>
                @error('agree')<p class="error-text">{{ $message }}</p>@enderror
                <button class="btn btn-primary w-full !py-3 text-base">Buat Akun & Mulai Mendaftar <x-icon name="arrow-right" class="size-4" /></button>
                <p class="text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Masuk</a></p>
            </form>
        </div>
    @endif
</div>
@endsection
