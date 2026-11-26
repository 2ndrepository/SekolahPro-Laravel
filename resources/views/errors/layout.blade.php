<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('code') · @yield('title')</title>
    <script>try{var t=localStorage.getItem('theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')}catch(e){}</script>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center p-6 antialiased">
<div class="relative w-full max-w-lg text-center">
    <div class="pointer-events-none absolute -top-20 left-1/2 size-72 -translate-x-1/2 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="relative card p-10 shadow-xl">
        <span class="tone-emerald tile tile-solid mx-auto size-20 rounded-3xl"><x-icon :name="trim($__env->yieldContent('icon'))" class="size-10" /></span>
        <p class="mt-6 text-7xl font-black tracking-tight text-slate-200 dark:text-white/10">@yield('code')</p>
        <h1 class="-mt-2 text-2xl font-bold text-slate-900 dark:text-white">@yield('title')</h1>
        <p class="mt-2 text-slate-500 dark:text-slate-400">@yield('message')</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ url('/') }}" class="btn btn-primary"><x-icon name="home" class="size-4" /> Ke Beranda</a>
            <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>
