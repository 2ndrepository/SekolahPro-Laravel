@extends('layouts.app')
@section('title', ucfirst($cfg['singular']))

@section('content')
<x-page-header :title="ucfirst($cfg['singular']).': '.($item->name ?? $item->title ?? $item->full_name ?? '#'.$item->getKey())" :subtitle="$cfg['subtitle']" :back="route($cfg['route'].'.index')">
    <x-slot:actions>
        @foreach ($rowActions as $a)
            @if (isset($a['post']))
                <form method="POST" action="{{ $a['post'] }}" @if (! empty($a['confirm'])) data-confirm="{{ $a['confirm'] }}" data-confirm-title="{{ $a['label'] }}" data-confirm-tone="primary" @endif>@csrf
                    <button class="btn btn-secondary"><x-icon :name="$a['icon'] ?? 'zap'" class="size-4" /> {{ $a['label'] }}</button></form>
            @else
                <a href="{{ $a['href'] }}" class="btn btn-secondary" @if (! empty($a['blank'])) target="_blank" @endif><x-icon :name="$a['icon'] ?? 'link'" class="size-4" /> {{ $a['label'] }}</a>
            @endif
        @endforeach
        @if ($canManage && $cfg['form'] === 'page')
            <a href="{{ route($cfg['route'].'.edit', $item->getKey()) }}" class="btn btn-primary"><x-icon name="pencil" class="size-4" /> Ubah</a>
        @endif
    </x-slot:actions>
</x-page-header>

<div class="card card-pad max-w-4xl animate-fade-up">
    <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-2">
        @foreach ($cfg['fields'] as $f)
            @if (! isset($f['name']))
                <h4 class="sm:col-span-2 border-b border-slate-100 pb-2 text-xs font-bold tracking-wider text-emerald-700 uppercase dark:border-white/[0.06] dark:text-emerald-400">{{ $f['section'] }}</h4>
            @elseif (! in_array($f['type'], ['password']))
                @php
                    $val = $item->{$f['name']};
                    $display = match ($f['type']) {
                        'date' => $val ? tgl($val, 'd F Y') : '—',
                        'checkbox' => $val ? 'Ya' : 'Tidak',
                        'select' => ($options[$f['name']][$val] ?? $val) ?: '—',
                        'richtext' => null,
                        'image', 'file' => null,
                        default => ($val !== null && $val !== '') ? $val : '—',
                    };
                @endphp
                <div class="{{ in_array($f['type'], ['textarea', 'richtext']) ? 'sm:col-span-2' : '' }}">
                    <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">{{ $f['label'] }}</dt>
                    <dd class="mt-1 text-sm text-slate-800 dark:text-slate-100">
                        @if ($f['type'] === 'richtext')
                            <div class="rich">{!! $val !!}</div>
                        @elseif ($f['type'] === 'image')
                            @if ($val)<img src="{{ upload_url($val) }}" class="max-h-40 rounded-xl ring-1 ring-slate-200" alt="">@else — @endif
                        @elseif ($f['type'] === 'file')
                            {{ $val ? basename($val) : '—' }}
                        @else
                            {!! nl2br(e($display)) !!}
                        @endif
                    </dd>
                </div>
            @endif
        @endforeach
    </dl>
</div>
@endsection
