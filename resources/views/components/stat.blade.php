@props(['label', 'value', 'icon' => 'package', 'tone' => 'indigo', 'hint' => null, 'href' => null])
<{!! $href ? 'a href="'.e($href).'"' : 'div' !!} class="tone-{{ $tone }} card group relative block overflow-hidden p-5 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-slate-900/5 dark:hover:ring-white/15">
    <div class="pointer-events-none absolute -top-8 -right-8 size-28 rounded-full opacity-20 blur-2xl transition group-hover:opacity-40" style="background: var(--tone-solid)"></div>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="truncate text-[11px] font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">{{ $label }}</p>
            <p class="mt-2 truncate text-xl font-bold tracking-tight text-slate-900 tabular-nums sm:text-[1.4rem] dark:text-white">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 truncate text-xs text-slate-500 dark:text-slate-400">{{ $hint }}</p>
            @endif
        </div>
        <span class="tile tile-solid size-10 shrink-0"><x-icon :name="$icon" class="size-5" /></span>
    </div>
</{{ $href ? 'a' : 'div' }}>
