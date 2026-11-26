<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk · {{ config('app.name') }}</title>
    <script>try{var t=localStorage.getItem('theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')}catch(e){}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
@php $logo = upload_url(setting('logo')); @endphp
<div class="grid min-h-screen lg:grid-cols-[1.1fr_1fr]">

    {{-- Panel brand --}}
    <section class="relative hidden overflow-hidden bg-[#08201c] p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <div class="pointer-events-none absolute -top-32 -left-24 size-[32rem] rounded-full bg-emerald-500/35 blur-[110px]"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 size-[30rem] rounded-full bg-teal-500/30 blur-[110px]"></div>
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-30"></div>

        <a href="{{ route('home') }}" class="relative flex items-center gap-3">
            @if ($logo)<img src="{{ $logo }}" class="size-11 rounded-xl bg-white object-contain p-1" alt="">
            @else<span class="flex size-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 shadow-lg shadow-emerald-500/40"><x-icon name="graduation-cap" class="size-6" /></span>@endif
            <span><span class="block text-xl font-bold tracking-tight">{{ config('app.name') }}</span><span class="block text-xs text-emerald-200/70">{{ setting('school_name') }}</span></span>
        </a>

        <div class="relative max-w-lg">
            <h1 class="text-4xl leading-tight font-extrabold tracking-tight xl:text-5xl">Satu platform untuk <span class="bg-gradient-to-r from-emerald-300 to-teal-200 bg-clip-text text-transparent">website sekolah & PPDB online</span>.</h1>
            <p class="mt-5 text-lg text-emerald-50/75">Kelola pendaftaran siswa baru, data akademik, keuangan, konten website, hingga perpustakaan — dalam satu aplikasi.</p>
            <div class="mt-10 grid grid-cols-2 gap-4">
                @foreach ([['clipboard-check', 'PPDB Online', 'Daftar, verifikasi, seleksi, pengumuman'], ['users-round', '9 Role Pengguna', 'Hak akses terpisah & aman'], ['wallet', 'Pembayaran Manual', 'Verifikasi bukti transfer'], ['chart-column', 'Laporan PDF & CSV', 'Siap cetak ber-kop sekolah']] as [$i, $t, $d])
                    <div class="rounded-2xl bg-white/[0.07] p-4 ring-1 ring-white/10 backdrop-blur"><x-icon :name="$i" class="size-5 text-emerald-300" /><p class="mt-2 text-sm font-semibold">{{ $t }}</p><p class="text-xs text-emerald-100/60">{{ $d }}</p></div>
                @endforeach
            </div>
        </div>
        <p class="relative text-xs text-emerald-100/40">Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }} · MySQL</p>
    </section>

    {{-- Form login --}}
    <section class="flex items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-md animate-fade-up">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/40"><x-icon name="graduation-cap" class="size-5" /></span>
                <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">{{ config('app.name') }}</span>
            </a>

            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Selamat datang 👋</h2>
            <p class="mt-2 text-slate-500 dark:text-slate-400">Masuk sebagai staf sekolah atau calon peserta didik.</p>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5" x-data="{ show: false }">
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <div class="relative">
                        <x-icon name="mail" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="nama@email.com" class="input pl-10 {{ $errors->has('email') ? 'has-error' : '' }}">
                    </div>
                    @error('email')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="label">Kata Sandi</label>
                    <div class="relative">
                        <x-icon name="lock-keyhole" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                        <input id="password" name="password" :type="show ? 'text' : 'password'" autocomplete="current-password" required placeholder="••••••••" class="input pr-11 pl-10">
                        <button type="button" @click="show = !show" class="absolute top-1/2 right-2 -translate-y-1/2 rounded-lg p-1.5 text-slate-400 hover:text-slate-600" aria-label="Tampilkan kata sandi">
                            <x-icon name="eye" class="size-4" x-show="!show" /><x-icon name="eye-off" class="size-4" x-show="show" x-cloak />
                        </button>
                    </div>
                </div>
                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                    <input type="checkbox" name="remember" class="check"> Ingat saya di perangkat ini
                </label>
                <button type="submit" class="btn btn-primary w-full py-3 text-base">Masuk <x-icon name="arrow-right" class="size-4" /></button>
            </form>

            <div class="mt-8 rounded-2xl bg-emerald-50 p-4 text-sm dark:bg-emerald-500/10">
                <p class="font-semibold text-emerald-900 dark:text-emerald-200">Belum punya akun pendaftar?</p>
                <p class="mt-0.5 text-emerald-800/80 dark:text-emerald-300/80">Calon peserta didik baru dapat membuat akun PPDB sendiri.</p>
                <a href="{{ route('ppdb.register') }}" class="mt-2 inline-flex items-center gap-1 font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Daftar PPDB <x-icon name="arrow-right" class="size-3.5" /></a>
            </div>
            <p class="mt-6 text-center text-sm"><a href="{{ route('home') }}" class="text-slate-500 hover:text-emerald-700">← Kembali ke website</a></p>
        </div>
    </section>
</div>
</body>
</html>
