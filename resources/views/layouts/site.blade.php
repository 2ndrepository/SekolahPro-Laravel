<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = setting('school_name');
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle ? $pageTitle.' — '.$siteName : setting('seo_title');
        $desc = trim($__env->yieldContent('meta_description')) ?: setting('seo_description');
        $keywords = trim($__env->yieldContent('meta_keywords')) ?: setting('seo_keywords');
        $ogImage = trim($__env->yieldContent('og_image')) ?: upload_url(setting('seo_og_image')) ?: upload_url(setting('logo'));
        $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
        $logo = upload_url(setting('logo'));
        $menuPages = \App\Models\Page::where('is_published', true)->where('show_in_menu', true)->orderBy('sort_order')->get(['title', 'slug']);
        $is = fn (string ...$p) => request()->routeIs(...$p);
        $openBatch = \App\Models\PpdbBatch::openBatch();
    @endphp
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ Str::limit($desc, 160) }}">
    <meta name="keywords" content="{{ $keywords }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if (setting('google_verification'))<meta name="google-site-verification" content="{{ setting('google_verification') }}">@endif
    <meta property="og:type" content="{{ trim($__env->yieldContent('og_type')) ?: 'website' }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ Str::limit($desc, 200) }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="id_ID">
    @if ($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ Str::limit($desc, 200) }}">
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'EducationalOrganization', 'name' => $siteName, 'url' => url('/'), 'logo' => $logo, 'description' => setting('seo_description'),
        'telephone' => setting('school_phone'), 'email' => setting('school_email'), 'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('school_address'), 'addressCountry' => 'ID']], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('jsonld')
    <script>try{var t=localStorage.getItem('theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')}catch(e){}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if (setting('analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('analytics_id') }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ setting('analytics_id') }}');</script>
    @endif
    @stack('head')
</head>
<body class="min-h-screen bg-white antialiased dark:bg-[#07100e]">
{{-- Bar atas --}}
<div class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-700 text-[12px] text-emerald-50">
    <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-2 sm:px-6 lg:px-8">
        <div class="hidden shrink-0 items-center gap-4 md:flex">
            <span class="inline-flex items-center gap-1.5"><x-icon name="phone" class="size-3.5" /> {{ setting('school_phone') }}</span>
            <span class="inline-flex items-center gap-1.5"><x-icon name="mail" class="size-3.5" /> {{ setting('school_email') }}</span>
        </div>
        <div class="relative min-w-0 flex-1 overflow-hidden md:ml-4"><div class="flex w-max animate-marquee gap-16 whitespace-nowrap"><span>📢 {{ setting('running_text') }}</span><span>📢 {{ setting('running_text') }}</span></div></div>
        <a href="{{ route('login') }}" class="hidden shrink-0 items-center gap-1.5 font-semibold hover:underline sm:inline-flex"><x-icon name="lock-keyhole" class="size-3.5" /> Masuk</a>
    </div>
</div>

<header x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 8" class="sticky top-0 z-40 border-b transition" :class="scrolled ? 'border-slate-200/70 bg-white/85 shadow-sm backdrop-blur-xl dark:border-white/10 dark:bg-[#07100e]/85' : 'border-transparent bg-white dark:bg-[#07100e]'">
    <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:px-6 lg:h-[4.5rem] lg:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            @if ($logo)<img src="{{ $logo }}" class="size-10 object-contain" alt="Logo {{ $siteName }}">
            @else<span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/30"><x-icon name="graduation-cap" class="size-6" /></span>@endif
            <span class="min-w-0 leading-tight"><span class="block truncate text-[15px] font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $siteName }}</span><span class="block truncate text-[11px] text-slate-500">{{ setting('school_tagline') }}</span></span>
        </a>

        <nav class="ml-auto hidden items-center lg:flex">
            <a href="{{ route('home') }}" class="site-link {{ $is('home') ? 'active' : '' }}">Beranda</a>
            <div class="relative" x-data="{ o: false }" @mouseenter="o = true" @mouseleave="o = false">
                <button class="site-link inline-flex items-center gap-1 {{ $is('page.*', 'teachers.public', 'facilities.public') ? 'active' : '' }}">Profil <x-icon name="chevron-down" class="size-3.5" /></button>
                <div x-show="o" x-cloak x-transition.opacity class="absolute left-0 w-56 pt-2"><div class="card p-1.5 shadow-xl">
                    @foreach ($menuPages as $mp)<a href="{{ route('page.show', $mp->slug) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-200 dark:hover:bg-white/5">{{ $mp->title }}</a>@endforeach
                    <a href="{{ route('teachers.public') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-200 dark:hover:bg-white/5">Guru & Staf</a>
                    <a href="{{ route('facilities.public') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-200 dark:hover:bg-white/5">Fasilitas</a>
                </div></div>
            </div>
            <a href="{{ route('news.index') }}" class="site-link {{ $is('news.*') ? 'active' : '' }}">Berita</a>
            <div class="relative" x-data="{ o: false }" @mouseenter="o = true" @mouseleave="o = false">
                <button class="site-link inline-flex items-center gap-1 {{ $is('extracurriculars.public', 'achievements.public', 'alumni.public', 'gallery.*') ? 'active' : '' }}">Kesiswaan <x-icon name="chevron-down" class="size-3.5" /></button>
                <div x-show="o" x-cloak x-transition.opacity class="absolute left-0 w-52 pt-2"><div class="card p-1.5 shadow-xl">
                    @foreach ([['Ekstrakurikuler', 'extracurriculars.public'], ['Prestasi', 'achievements.public'], ['Alumni', 'alumni.public'], ['Galeri Foto', 'gallery.index']] as [$l, $r])<a href="{{ route($r) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-200 dark:hover:bg-white/5">{{ $l }}</a>@endforeach
                </div></div>
            </div>
            <a href="{{ route('agenda.public') }}" class="site-link {{ $is('agenda.public') ? 'active' : '' }}">Agenda</a>
            <div class="relative" x-data="{ o: false }" @mouseenter="o = true" @mouseleave="o = false">
                <button class="site-link inline-flex items-center gap-1 {{ $is('library.public', 'downloads.public', 'complaint.*', 'contact') ? 'active' : '' }}">Layanan <x-icon name="chevron-down" class="size-3.5" /></button>
                <div x-show="o" x-cloak x-transition.opacity class="absolute right-0 w-52 pt-2"><div class="card p-1.5 shadow-xl">
                    @foreach ([['Perpustakaan', 'library.public'], ['Pusat Unduhan', 'downloads.public'], ['Pengaduan', 'complaint.form'], ['Kontak', 'contact']] as [$l, $r])<a href="{{ route($r) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 dark:text-slate-200 dark:hover:bg-white/5">{{ $l }}</a>@endforeach
                </div></div>
            </div>
        </nav>

        <div class="ml-auto flex items-center gap-1.5 lg:ml-3">
            <a href="{{ route('search') }}" class="btn-icon" aria-label="Cari"><x-icon name="search" class="size-5" /></a>
            <button type="button" class="btn-icon" x-data @click="$store.theme.toggle()" aria-label="Ganti tema"><x-icon name="moon" class="size-5 dark:hidden" /><x-icon name="sun" class="hidden size-5 dark:block" /></button>
            <a href="{{ route('ppdb.info') }}" class="btn btn-primary btn-sm hidden sm:inline-flex {{ $openBatch ? '' : '' }}"><x-icon name="sparkles" class="size-4" /> PPDB {{ $openBatch ? 'Dibuka' : 'Online' }}</a>
            <button type="button" class="btn-icon lg:hidden" @click="open = !open" aria-label="Menu"><x-icon name="menu" class="size-6" x-show="!open" /><x-icon name="x" class="size-6" x-show="open" x-cloak /></button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div x-show="open" x-cloak x-transition class="max-h-[80vh] overflow-y-auto border-t border-slate-100 bg-white px-4 py-3 lg:hidden dark:border-white/10 dark:bg-[#0e1816]">
        @php
            $mobile = [['Beranda', 'home']];
            foreach ($menuPages as $mp) { $mobile[] = [$mp->title, 'page.show', $mp->slug]; }
            $mobile = array_merge($mobile, [['Guru & Staf', 'teachers.public'], ['Fasilitas', 'facilities.public'], ['Berita', 'news.index'], ['Ekstrakurikuler', 'extracurriculars.public'], ['Prestasi', 'achievements.public'], ['Alumni', 'alumni.public'],
                ['Galeri Foto', 'gallery.index'], ['Agenda', 'agenda.public'], ['Perpustakaan', 'library.public'], ['Pusat Unduhan', 'downloads.public'], ['Pengaduan', 'complaint.form'], ['Kontak', 'contact'], ['PPDB Online', 'ppdb.info'], ['Masuk', 'login']]);
        @endphp
        <div class="grid grid-cols-2 gap-1">
            @foreach ($mobile as $m)<a href="{{ route($m[1], $m[2] ?? []) }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 dark:text-slate-200 dark:hover:bg-white/5">{{ $m[0] }}</a>@endforeach
        </div>
    </div>
</header>

<main>@yield('content')</main>

<footer class="mt-20 bg-[#08201c] text-slate-300">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-1">
            <div class="flex items-center gap-3">
                @if ($logo)<img src="{{ $logo }}" class="size-11 rounded-xl bg-white object-contain p-1" alt="">@else<span class="flex size-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 text-white"><x-icon name="graduation-cap" class="size-6" /></span>@endif
                <p class="text-lg font-extrabold text-white">{{ $siteName }}</p>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-slate-400">{{ setting('school_tagline') }}. NPSN {{ setting('school_npsn') }} · Akreditasi {{ setting('school_accreditation') }} · Berdiri {{ setting('school_founded') }}.</p>
            <div class="mt-5 flex gap-2">
                @foreach ([['social_facebook', 'facebook', 'Facebook'], ['social_instagram', 'instagram', 'Instagram'], ['social_youtube', 'youtube', 'YouTube']] as [$k, $ic, $lab])
                    @if (setting($k))<a href="{{ setting($k) }}" target="_blank" rel="noopener" aria-label="{{ $lab }}" class="flex size-9 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-emerald-500"><x-icon :name="$ic" class="size-4" /></a>@endif
                @endforeach
            </div>
        </div>
        <div>
            <h4 class="mb-4 text-sm font-bold tracking-wider text-white uppercase">Tautan Cepat</h4>
            <ul class="space-y-2 text-sm">
                @foreach ([['Berita & Pengumuman', 'news.index'], ['PPDB Online', 'ppdb.info'], ['Cek Hasil PPDB', 'ppdb.result'], ['Agenda Sekolah', 'agenda.public'], ['Galeri Foto', 'gallery.index'], ['Pusat Unduhan', 'downloads.public']] as [$l, $r])
                    <li><a href="{{ route($r) }}" class="transition hover:text-emerald-300">{{ $l }}</a></li>@endforeach
            </ul>
        </div>
        <div>
            <h4 class="mb-4 text-sm font-bold tracking-wider text-white uppercase">Layanan</h4>
            <ul class="space-y-2 text-sm">
                @foreach ([['Perpustakaan Digital', 'library.public'], ['Guru & Staf', 'teachers.public'], ['Ekstrakurikuler', 'extracurriculars.public'], ['Alumni', 'alumni.public'], ['Pengaduan & Aspirasi', 'complaint.form'], ['Lacak Pengaduan', 'complaint.track']] as [$l, $r])
                    <li><a href="{{ route($r) }}" class="transition hover:text-emerald-300">{{ $l }}</a></li>@endforeach
            </ul>
        </div>
        <div>
            <h4 class="mb-4 text-sm font-bold tracking-wider text-white uppercase">Kontak</h4>
            <ul class="space-y-3 text-sm">
                <li class="flex gap-3"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-emerald-400" /> {{ setting('school_address') }}</li>
                <li class="flex gap-3"><x-icon name="phone" class="size-4 shrink-0 text-emerald-400" /> {{ setting('school_phone') }}</li>
                <li class="flex gap-3"><x-icon name="mail" class="size-4 shrink-0 text-emerald-400" /> {{ setting('school_email') }}</li>
            </ul>
            <a href="{{ wa_link(setting('school_whatsapp'), 'Halo, saya ingin bertanya tentang '.$siteName) }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm mt-5"><x-icon name="phone" class="size-4" /> Chat WhatsApp</a>
        </div>
    </div>
    <div class="border-t border-white/10"><div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
        <p>© {{ date('Y') }} {{ $siteName }}. Seluruh hak cipta dilindungi.</p>
        <p>Dibangun dengan {{ config('app.name') }} · <a href="{{ route('login') }}" class="hover:text-emerald-300">Masuk Staf / Pendaftar</a></p>
    </div></div>
</footer>

@php
    $toasts = [];
    if (session('success')) $toasts[] = ['type' => 'success', 'message' => session('success')];
    if (session('error')) $toasts[] = ['type' => 'error', 'message' => session('error')];
@endphp
<div x-data='toasts(@json($toasts))' class="pointer-events-none fixed right-4 bottom-4 z-[70] flex w-[22rem] max-w-[calc(100vw-2rem)] flex-col gap-2">
    <template x-for="t in items" :key="t.id">
        <div x-transition class="card pointer-events-auto flex items-start gap-3 p-4 shadow-xl" :class="t.type === 'error' ? '!ring-rose-300' : '!ring-emerald-300'">
            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full text-white" :class="t.type === 'error' ? 'bg-rose-500' : 'bg-emerald-500'"><svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <p class="flex-1 text-sm font-medium text-slate-700 dark:text-slate-200" x-text="t.message"></p>
            <button type="button" @click="remove(t.id)" class="text-slate-400 hover:text-slate-600" aria-label="Tutup"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
        </div>
    </template>
</div>
@stack('scripts')
</body>
</html>
