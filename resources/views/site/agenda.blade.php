@extends('layouts.site')
@section('title', 'Agenda Sekolah')
@section('meta_description', 'Kalender dan agenda kegiatan '.setting('school_name').': akademik, ujian, libur, dan kegiatan sekolah.')

@section('content')
@include('site._hero', ['title' => 'Agenda Sekolah', 'subtitle' => 'Kalender akademik dan kegiatan sekolah, termasuk jadwal resmi PPDB.'])
<div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_22rem] lg:px-8">
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 dark:border-white/10">
            <a href="{{ route('agenda.public', ['bulan' => $prev]) }}" class="btn-icon" aria-label="Bulan sebelumnya"><x-icon name="chevron-left" /></a>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $month->locale('id')->translatedFormat('F Y') }}</h2>
            <div class="flex items-center gap-1"><a href="{{ route('agenda.public') }}" class="btn btn-secondary btn-sm">Hari ini</a><a href="{{ route('agenda.public', ['bulan' => $next]) }}" class="btn-icon" aria-label="Bulan berikutnya"><x-icon name="chevron-right" /></a></div>
        </div>
        <div class="grid grid-cols-7 border-b border-slate-100 bg-slate-50 text-center text-[11px] font-bold tracking-wider text-slate-500 uppercase dark:border-white/10 dark:bg-white/5">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $d)<div class="py-2.5">{{ $d }}</div>@endforeach
        </div>
        <div class="grid grid-cols-7">
            @foreach ($days as $d)
                <div class="min-h-[5.5rem] border-r border-b border-slate-100 p-1.5 last:border-r-0 sm:min-h-[6.5rem] dark:border-white/[0.06] {{ $d['in_month'] ? '' : 'bg-slate-50/60 dark:bg-white/[0.02]' }}">
                    <span class="inline-flex size-6 items-center justify-center rounded-full text-xs font-semibold {{ $d['date']->isToday() ? 'bg-emerald-600 text-white' : ($d['in_month'] ? ($d['date']->isSunday() ? 'text-rose-500' : 'text-slate-700 dark:text-slate-200') : 'text-slate-300 dark:text-slate-600') }}">{{ $d['date']->day }}</span>
                    <div class="mt-1 space-y-0.5">
                        @foreach ($d['events']->take(3) as $e)
                            <div class="tone-{{ $e->tone() }} truncate rounded px-1 py-0.5 text-[10px] leading-tight font-semibold sm:text-[11px]" style="background: var(--tone-soft); color: var(--tone-text)" title="{{ $e->title }}">{{ $e->title }}</div>
                        @endforeach
                        @if ($d['events']->count() > 3)<p class="px-1 text-[10px] text-slate-400">+{{ $d['events']->count() - 3 }} lagi</p>@endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-3 border-t border-slate-100 px-5 py-3 text-xs dark:border-white/10">@foreach (\App\Models\Event::CATEGORIES as $k => [$l, $t])<span class="tone-{{ $t }} inline-flex items-center gap-1.5 text-slate-500"><span class="size-2.5 rounded-full" style="background: var(--tone-solid)"></span>{{ $l }}</span>@endforeach</div>
    </div>

    <aside>
        <h3 class="mb-4 text-lg font-bold text-slate-900 dark:text-white">Agenda Mendatang</h3>
        <div class="space-y-3">
            @forelse ($upcoming as $e)
                <div class="tone-{{ $e->tone() }} card flex gap-4 p-4">
                    <div class="tile tile-solid h-14 w-12 shrink-0 flex-col rounded-xl leading-none"><span class="text-xl font-extrabold">{{ $e->start_date->format('d') }}</span><span class="text-[10px] font-bold uppercase">{{ tgl($e->start_date, 'M') }}</span></div>
                    <div class="min-w-0"><p class="text-sm font-bold text-slate-900 dark:text-white">{{ $e->title }}</p><p class="text-xs text-slate-500">{{ $e->dateRange() }}@if ($e->start_time) · {{ $e->start_time }}{{ $e->end_time ? '–'.$e->end_time : '' }}@endif</p>@if ($e->location)<p class="text-xs text-slate-500">📍 {{ $e->location }}</p>@endif</div>
                </div>
            @empty<div class="card"><x-empty icon="calendar-check" title="Belum ada agenda" /></div>@endforelse
        </div>
    </aside>
</div>
@endsection
