{{-- Satu sel tabel berbasis konfigurasi kolom. Variabel: $col, $row --}}
@php
    $v = isset($col['value']) ? ($col['value'])($row) : data_get($row, $col['key']);
    $sub = isset($col['sub']) ? (is_callable($col['sub']) ? ($col['sub'])($row) : data_get($row, $col['sub'])) : null;
    $type = $col['type'] ?? 'text';
@endphp
@switch($type)
    @case('title')
        <p class="font-semibold text-slate-900 dark:text-white">{{ $v ?: '—' }}</p>
        @if ($sub)<p class="max-w-xs truncate text-xs text-slate-500">{{ $sub }}</p>@endif
        @break
    @case('avatar')
        @php $photo = $col['photo'] ?? 'photo'; $img = upload_url($row->{$photo}); @endphp
        <div class="flex items-center gap-3">
            @if ($img)
                <img src="{{ $img }}" alt="" loading="lazy" class="size-10 shrink-0 rounded-full object-cover ring-1 ring-slate-200 dark:ring-white/10">
            @else
                <span class="tone-{{ $col['tone'] ?? 'emerald' }} tile size-10 rounded-full text-xs font-bold">{{ method_exists($row, 'initials') ? $row->initials() : '' }}</span>
            @endif
            <div class="min-w-0">
                <p class="truncate font-semibold text-slate-900 dark:text-white">{{ $v }}</p>
                @if ($sub)<p class="truncate text-xs text-slate-500">{{ $sub }}</p>@endif
            </div>
        </div>
        @break
    @case('image')
        @php $img = upload_url($v); @endphp
        @if ($img)
            <img src="{{ $img }}" alt="" loading="lazy" class="{{ $col['size'] ?? 'h-11 w-16' }} rounded-lg object-cover ring-1 ring-slate-200 dark:ring-white/10">
        @else
            <span class="tone-slate tile {{ $col['size'] ?? 'h-11 w-16' }}"><x-icon name="image" class="size-4" /></span>
        @endif
        @break
    @case('badge')
        @php
            $map = $col['badges'] ?? [];
            $label = $map[$v][0] ?? ($v ?: '—');
            $tone = $map[$v][1] ?? 'slate';
        @endphp
        <x-badge :tone="$tone" dot>{{ $label }}</x-badge>
        @break
    @case('bool')
        @php $lbl = $col['labels'] ?? ['Aktif', 'Nonaktif']; @endphp
        <x-badge :tone="$v ? 'emerald' : 'slate'" dot>{{ $v ? $lbl[0] : $lbl[1] }}</x-badge>
        @break
    @case('tone')
        <span class="tone-{{ $v }} inline-flex items-center gap-2"><span class="size-4 rounded-full" style="background: var(--tone-solid)"></span><span class="text-xs capitalize text-slate-500">{{ $v }}</span></span>
        @break
    @case('code')
        <code class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700 dark:bg-white/10 dark:text-slate-200">{{ $v ?: '—' }}</code>
        @break
    @case('date')
        <span class="whitespace-nowrap">{{ $v ? tgl($v) : '—' }}</span>
        @break
    @case('datetime')
        <span class="whitespace-nowrap">{{ $v ? tgl($v, 'd M Y H:i') : '—' }}</span>
        @break
    @case('money')
        <span class="font-semibold tabular-nums text-slate-800 dark:text-slate-100">{{ rupiah($v) }}</span>
        @break
    @case('number')
        <span class="font-semibold tabular-nums text-slate-700 dark:text-slate-200">{{ number_format((float) $v, 0, ',', '.') }}</span>
        @break
    @case('file')
        @if ($v)<span class="inline-flex items-center gap-1 text-xs text-emerald-700 dark:text-emerald-400"><x-icon name="file-text" class="size-3.5" /> {{ strtoupper($row->file_ext ?? 'file') }}</span>@else<span class="text-slate-300">—</span>@endif
        @break
    @default
        <p class="{{ $col['wrap'] ?? false ? '' : 'max-w-xs truncate' }} text-slate-600 dark:text-slate-300">{{ ($v !== null && $v !== '') ? $v : '—' }}</p>
        @if ($sub)<p class="max-w-xs truncate text-xs text-slate-500">{{ $sub }}</p>@endif
@endswitch
