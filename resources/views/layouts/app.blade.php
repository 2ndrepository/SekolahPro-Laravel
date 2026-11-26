<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <script>try{var t=localStorage.getItem('theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')}catch(e){}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen antialiased">
@php
    $user = auth()->user();
    $logo = upload_url(setting('logo'));
    $isApplicant = $user->isApplicant();
@endphp
<div x-data="{ sidebar: false }" class="flex min-h-screen" @keydown.escape.window="sidebar = false">

    {{-- Overlay mobile --}}
    <div x-show="sidebar" x-cloak x-transition.opacity class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-sm lg:hidden" @click="sidebar = false"></div>

    {{-- ===== SIDEBAR ===== --}}
    <aside class="no-print fixed inset-y-0 left-0 z-40 flex w-[17rem] -translate-x-full flex-col overflow-hidden bg-[#08201c] transition-transform duration-300 lg:translate-x-0"
        :class="{ 'translate-x-0': sidebar }">
        <div class="pointer-events-none absolute -top-24 -left-16 size-72 rounded-full bg-emerald-500/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-20 size-72 rounded-full bg-teal-500/20 blur-3xl"></div>

        <a href="{{ $user->homeUrl() }}" class="relative flex h-16 shrink-0 items-center gap-3 px-5">
            @if ($logo)
                <img src="{{ $logo }}" alt="Logo" class="size-9 rounded-xl bg-white object-contain p-1">
            @else
                <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 text-white shadow-lg shadow-emerald-500/40"><x-icon name="graduation-cap" class="size-5" /></span>
            @endif
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-[15px] font-bold tracking-tight text-white">{{ config('app.name') }}</span>
                <span class="block truncate text-[11px] text-emerald-200/60">{{ setting('school_name') }}</span>
            </span>
        </a>

        <nav class="relative flex-1 overflow-y-auto px-3 pb-4">
            @include($isApplicant ? 'partials.sidebar-portal' : 'partials.sidebar')
        </nav>

        <div class="relative border-t border-white/[0.06] p-3">
            <a href="{{ route('profile') }}" class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/[0.06]">
                @if ($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" class="size-9 rounded-full object-cover ring-2 ring-white/10" alt="">
                @else
                    <span class="flex size-9 items-center justify-center rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 text-xs font-bold text-white">{{ $user->initials() }}</span>
                @endif
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-sm font-semibold text-white">{{ $user->name }}</span>
                    <span class="block truncate text-[11px] text-emerald-200/60">{{ $user->roleLabel() }}</span>
                </span>
            </a>
        </div>
    </aside>

    {{-- ===== KONTEN ===== --}}
    <div class="flex min-w-0 flex-1 flex-col lg:pl-[17rem]">
        <header class="no-print glass sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200/70 px-4 sm:px-6 lg:px-8 dark:border-white/[0.06]">
            <button type="button" class="btn-icon lg:hidden" @click="sidebar = true" aria-label="Menu"><x-icon name="menu" /></button>

            @unless ($isApplicant)
                <form action="{{ route('admin.search') }}" method="GET" class="relative hidden max-w-md flex-1 sm:block">
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                    <input name="q" type="search" placeholder="Cari siswa, guru, pendaftar, buku…  ( tekan / )" class="input !rounded-full !bg-slate-100/80 py-2 pl-10 !ring-0 focus:!ring-2 dark:!bg-white/[0.06]"
                        x-data @keydown.window="if ($event.key === '/' && !['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName) && !document.activeElement.isContentEditable) { $event.preventDefault(); $el.focus() }">
                </form>
            @endunless

            <div class="ml-auto flex items-center gap-1.5">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost btn-sm hidden md:inline-flex"><x-icon name="globe" class="size-4" /> Lihat Website</a>

                {{-- Tema --}}
                <button type="button" class="btn-icon" x-data @click="$store.theme.toggle()" aria-label="Ganti tema">
                    <x-icon name="moon" class="size-5 dark:hidden" /><x-icon name="sun" class="hidden size-5 dark:block" />
                </button>

                {{-- Notifikasi --}}
                <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                    <button type="button" class="btn-icon relative" @click="open = !open" aria-label="Notifikasi">
                        <x-icon name="bell" class="size-5" />
                        @if ($unreadCount > 0)<span class="absolute top-1.5 right-1.5 flex size-4 items-center justify-center rounded-full bg-rose-500 text-[9px] font-bold text-white ring-2 ring-white dark:ring-[#07100e]">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>@endif
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right class="card absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden shadow-xl">
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 dark:border-white/[0.06]">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Notifikasi</p>
                            @if ($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">Tandai semua dibaca</button></form>
                            @endif
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            @forelse ($recentNotifications as $n)
                                <a href="{{ route('notifications.open', $n->id) }}" class="flex items-start gap-3 px-4 py-3 transition hover:bg-slate-50 dark:hover:bg-white/5 {{ $n->isUnread() ? 'bg-emerald-50/50 dark:bg-emerald-500/5' : '' }}">
                                    <span class="tone-{{ $n->tone }} tile mt-0.5 size-8"><x-icon :name="$n->icon" class="size-4" /></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm {{ $n->isUnread() ? 'font-semibold text-slate-900 dark:text-white' : 'text-slate-700 dark:text-slate-300' }}">{{ $n->title }}</span>
                                        @if ($n->body)<span class="line-clamp-2 block text-xs text-slate-500">{{ $n->body }}</span>@endif
                                        <span class="block text-[11px] text-slate-400">{{ $n->created_at->diffForHumans() }}</span>
                                    </span>
                                    @if ($n->isUnread())<span class="mt-2 size-2 shrink-0 rounded-full bg-emerald-500"></span>@endif
                                </a>
                            @empty
                                <p class="px-4 py-8 text-center text-sm text-slate-500">Belum ada notifikasi 🎉</p>
                            @endforelse
                        </div>
                        <a href="{{ route('notifications.index') }}" class="block border-t border-slate-100 px-4 py-2.5 text-center text-xs font-semibold text-emerald-600 hover:bg-slate-50 dark:border-white/[0.06] dark:text-emerald-400 dark:hover:bg-white/5">Lihat semua notifikasi</a>
                    </div>
                </div>

                {{-- Menu user --}}
                <div x-data="{ open: false }" @click.outside="open = false" class="relative ml-1">
                    <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-full p-0.5 pr-2 transition hover:bg-slate-100 dark:hover:bg-white/10">
                        @if ($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" class="size-8 rounded-full object-cover" alt="">
                        @else
                            <span class="flex size-8 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-xs font-bold text-white">{{ $user->initials() }}</span>
                        @endif
                        <x-icon name="chevron-down" class="hidden size-4 text-slate-400 sm:block" />
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right class="card absolute right-0 mt-2 w-64 overflow-hidden shadow-xl">
                        <div class="border-b border-slate-100 px-4 py-3 dark:border-white/[0.06]">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $user->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                            <x-badge :tone="$user->roleColor()" class="mt-2">{{ $user->roleLabel() }}</x-badge>
                        </div>
                        <div class="p-1.5">
                            <a href="{{ route('profile') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-white/5"><x-icon name="user-round" class="size-4" /> Profil Saya</a>
                            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-white/5"><x-icon name="globe" class="size-4" /> Lihat Website</a>
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10"><x-icon name="log-out" class="size-4" /> Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-[1600px] flex-1 px-4 py-6 sm:px-6 lg:px-8">
            @if (config('app.demo') && ! $isApplicant)
                <div class="no-print mb-5 flex items-center gap-2 rounded-xl bg-amber-50 px-4 py-2.5 text-xs font-medium text-amber-800 ring-1 ring-amber-200 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-500/20">
                    <x-icon name="info" class="size-4 shrink-0" /> Mode demo: seluruh data di aplikasi ini adalah data contoh fiktif.
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="no-print px-4 pb-6 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
            © {{ date('Y') }} {{ config('app.name') }} · {{ setting('school_name') }} · Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}
        </footer>
    </div>
</div>

{{-- Toast --}}
@php
    $toasts = [];
    if (session('success')) $toasts[] = ['type' => 'success', 'message' => session('success')];
    if (session('error')) $toasts[] = ['type' => 'error', 'message' => session('error')];
    if (session('status')) $toasts[] = ['type' => 'success', 'message' => session('status')];
    if ($errors->any() && ! session('error')) $toasts[] = ['type' => 'error', 'message' => 'Periksa kembali isian form Anda.'];
@endphp
<div x-data='toasts(@json($toasts))' class="no-print pointer-events-none fixed right-4 bottom-4 z-[70] flex w-[22rem] max-w-[calc(100vw-2rem)] flex-col gap-2">
    <template x-for="t in items" :key="t.id">
        <div x-transition:enter="transition duration-300" x-transition:enter-start="translate-x-8 opacity-0" x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
            class="card pointer-events-auto flex items-start gap-3 p-4 shadow-xl" :class="t.type === 'error' ? '!ring-rose-300 dark:!ring-rose-500/40' : '!ring-emerald-300 dark:!ring-emerald-500/40'">
            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full text-white" :class="t.type === 'error' ? 'bg-rose-500' : 'bg-emerald-500'">
                <svg x-show="t.type !== 'error'" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <svg x-show="t.type === 'error'" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </span>
            <p class="flex-1 text-sm font-medium text-slate-700 dark:text-slate-200" x-text="t.message"></p>
            <button type="button" @click="remove(t.id)" class="text-slate-400 hover:text-slate-600" aria-label="Tutup"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
        </div>
    </template>
</div>

{{-- Dialog konfirmasi global --}}
<div x-data="confirmDialog()" x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="open = false">
    <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" x-show="open" x-transition.opacity @click="open = false"></div>
    <div x-show="open" x-transition class="card relative w-full max-w-sm p-6 text-center shadow-2xl">
        <span class="mx-auto flex size-14 items-center justify-center rounded-full" :class="danger ? 'bg-rose-100 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400' : 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300'">
            <x-icon name="triangle-alert" class="size-7" />
        </span>
        <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white" x-text="title"></h3>
        <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400" x-text="message"></p>
        <div class="mt-6 flex gap-3">
            <button type="button" class="btn btn-secondary flex-1" @click="open = false">Batal</button>
            <button type="button" class="btn flex-1" :class="danger ? 'btn-danger' : 'btn-primary'" @click="accept()" x-text="button"></button>
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
