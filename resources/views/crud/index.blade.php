@extends('layouts.app')
@section('title', $cfg['title'])

@section('content')
@php
    $openOnError = $errors->any() && old('_mode');
    $hasActions = $canManage || $cfg['show'] || collect($rowActions)->flatten(1)->isNotEmpty();
    $importErrors = session('import_errors', []);
    $query = request()->query();
    $sortUrl = fn ($col) => request()->fullUrlWithQuery(['sort' => $col, 'dir' => ($sort === $col && $dir !== 'desc') ? 'desc' : 'asc']);
@endphp

<div x-data="{ modal: {{ $openOnError ? 'true' : 'false' }}, importModal: false, mode: '{{ old('_mode', 'create') }}', editId: @js(old('_id') ?: null),
        form: @js(old() ? array_merge($defaults, old()) : $defaults), rows: @js($rows), defaults: @js($defaults),
        create() { this.mode = 'create'; this.editId = null; this.form = { ...this.defaults }; this.modal = true; },
        edit(id) { this.mode = 'edit'; this.editId = id; this.form = { ...this.defaults, ...this.rows[id] }; this.modal = true; },
        get action() { return this.mode === 'create' ? '{{ route($cfg['route'].'.store') }}' : '{{ route($cfg['route'].'.update', '__ID__') }}'.replace('__ID__', this.editId); } }">

    <x-page-header :title="$cfg['title']" :subtitle="$cfg['subtitle']">
        <x-slot:actions>
            @foreach ($cfg['actions'] as $a)
                <a href="{{ is_callable($a['href']) ? ($a['href'])() : $a['href'] }}" class="btn {{ $a['class'] ?? 'btn-secondary' }}"><x-icon :name="$a['icon'] ?? 'link'" class="size-4" /> {{ $a['label'] }}</a>
            @endforeach
            @if ($cfg['export'])
                <a href="{{ route($cfg['route'].'.export', $query) }}" class="btn btn-secondary"><x-icon name="download" class="size-4" /> Ekspor CSV</a>
            @endif
            @if ($canManage && $cfg['import'])
                <button type="button" class="btn btn-secondary" @click="importModal = true"><x-icon name="upload" class="size-4" /> Impor CSV</button>
            @endif
            @if ($canManage)
                @if ($cfg['form'] === 'page')
                    <a href="{{ route($cfg['route'].'.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Tambah {{ ucfirst($cfg['singular']) }}</a>
                @else
                    <button type="button" class="btn btn-primary" @click="create()"><x-icon name="plus" class="size-4" /> Tambah {{ ucfirst($cfg['singular']) }}</button>
                @endif
            @endif
        </x-slot:actions>
    </x-page-header>

    @if ($stats)
        <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($stats as $s)
                <x-stat :label="$s['label']" :value="$s['value']" :icon="$s['icon'] ?? 'chart-column'" :tone="$s['tone'] ?? 'emerald'" :hint="$s['hint'] ?? null" />
            @endforeach
        </div>
    @endif

    @if ($importErrors)
        <div class="card mb-4 border-l-4 border-amber-400 p-4 text-sm">
            <p class="mb-1 font-semibold text-amber-700 dark:text-amber-400">Beberapa baris dilewati:</p>
            <ul class="list-disc space-y-0.5 pl-5 text-slate-600 dark:text-slate-300">@foreach ($importErrors as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card">
        <form method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 lg:flex-row lg:items-center dark:border-white/[0.06]">
            @if ($cfg['search'])
                <div class="relative min-w-0 flex-1">
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                    <input name="q" value="{{ $q }}" placeholder="Cari {{ mb_strtolower($cfg['title']) }}…" class="input pl-10">
                </div>
            @endif
            @foreach ($filters as $f)
                <select name="{{ $f['name'] }}" class="input lg:w-48" onchange="this.form.submit()" aria-label="{{ $f['label'] }}">
                    <option value="">{{ $f['label'] }}</option>
                    @foreach ($f['opts'] as $val => $label)
                        <option value="{{ $val }}" @selected((string) request($f['name']) === (string) $val)>{{ $label }}</option>
                    @endforeach
                </select>
            @endforeach
            @if ($cfg['search'])<button class="btn btn-secondary">Cari</button>@endif
            @if ($q || collect($filters)->contains(fn ($f) => request()->filled($f['name'])))
                <a href="{{ route($cfg['route'].'.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        @foreach ($cfg['columns'] as $col)
                            <th class="{{ in_array($col['type'] ?? '', ['money', 'number']) ? 'num' : '' }}">
                                @if (in_array($col['key'] ?? '', $cfg['sortable'], true))
                                    <a href="{{ $sortUrl($col['key']) }}" class="inline-flex items-center gap-1 hover:text-emerald-600">{{ $col['label'] }}<x-icon name="arrow-up-down" class="size-3 {{ $sort === $col['key'] ? 'text-emerald-600' : 'opacity-40' }}" /></a>
                                @else
                                    {{ $col['label'] }}
                                @endif
                            </th>
                        @endforeach
                        @if ($hasActions)<th class="w-32 text-right">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $row)
                    <tr>
                        @foreach ($cfg['columns'] as $col)
                            <td class="{{ in_array($col['type'] ?? '', ['money', 'number']) ? 'num' : '' }}">@include('crud._cell', ['col' => $col, 'row' => $row])</td>
                        @endforeach
                        @if ($hasActions)
                            <td class="text-right whitespace-nowrap">
                                @foreach ($rowActions[$row->getKey()] ?? [] as $a)
                                    @if (isset($a['post']))
                                        <form method="POST" action="{{ $a['post'] }}" class="inline" @if (! empty($a['confirm'])) data-confirm="{{ $a['confirm'] }}" data-confirm-title="{{ $a['label'] }}" data-confirm-button="Ya, lanjutkan" data-confirm-tone="primary" @endif>
                                            @csrf
                                            <button class="btn-icon" title="{{ $a['label'] }}"><x-icon :name="$a['icon'] ?? 'zap'" class="size-4" /></button>
                                        </form>
                                    @else
                                        <a href="{{ $a['href'] }}" class="btn-icon" title="{{ $a['label'] }}" @if (! empty($a['blank'])) target="_blank" @endif><x-icon :name="$a['icon'] ?? 'link'" class="size-4" /></a>
                                    @endif
                                @endforeach
                                @if ($cfg['show'])
                                    <a href="{{ route($cfg['route'].'.show', $row->getKey()) }}" class="btn-icon" title="Detail"><x-icon name="eye" class="size-4" /></a>
                                @endif
                                @if ($canManage)
                                    @if ($cfg['form'] === 'page')
                                        <a href="{{ route($cfg['route'].'.edit', $row->getKey()) }}" class="btn-icon" title="Ubah"><x-icon name="pencil" class="size-4" /></a>
                                    @else
                                        <button type="button" class="btn-icon" @click="edit({{ $row->getKey() }})" title="Ubah"><x-icon name="pencil" class="size-4" /></button>
                                    @endif
                                    <form method="POST" action="{{ route($cfg['route'].'.destroy', $row->getKey()) }}" class="inline"
                                        data-confirm="Hapus {{ $cfg['singular'] }} ini? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus {{ ucfirst($cfg['singular']) }}" data-confirm-button="Ya, hapus">
                                        @csrf @method('DELETE')
                                        <button class="btn-icon hover:!bg-rose-50 hover:!text-rose-600 dark:hover:!bg-rose-500/10" title="Hapus"><x-icon name="trash-2" class="size-4" /></button>
                                    </form>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ count($cfg['columns']) + 1 }}">
                        <x-empty :icon="$cfg['icon']" :title="($q || request()->hasAny(collect($filters)->pluck('name')->all())) ? 'Data tidak ditemukan' : 'Belum ada '.$cfg['singular']" :text="($q || request()->hasAny(collect($filters)->pluck('name')->all())) ? 'Coba ubah kata kunci atau filter pencarian.' : ($cfg['empty'] ?? 'Mulai dengan menambahkan data pertama Anda.')">
                            @if ($canManage && ! $q)
                                @if ($cfg['form'] === 'page')
                                    <a href="{{ route($cfg['route'].'.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Tambah {{ ucfirst($cfg['singular']) }}</a>
                                @else
                                    <button type="button" class="btn btn-primary" @click="create()"><x-icon name="plus" class="size-4" /> Tambah {{ ucfirst($cfg['singular']) }}</button>
                                @endif
                            @endif
                        </x-empty>
                    </td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $items->links() }}
    </div>

    {{-- Modal tambah / ubah --}}
    @if ($canManage && $cfg['form'] !== 'page')
    <x-modal show="modal" :width="$cfg['width']" :title="'Form '.ucfirst($cfg['singular'])">
        <form method="POST" :action="action" class="space-y-4" @if ($hasFile) enctype="multipart/form-data" @endif>
            @csrf
            <input type="hidden" name="_mode" :value="mode">
            <input type="hidden" name="_id" :value="editId">
            <template x-if="mode === 'edit'"><input type="hidden" name="_method" value="PUT"></template>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($cfg['fields'] as $f)
                    @include('crud._field', ['f' => $f, 'opts' => $options[$f['name'] ?? ''] ?? []])
                @endforeach
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn btn-secondary" @click="modal = false">Batal</button>
                <button class="btn btn-primary"><x-icon name="check" class="size-4" /> Simpan</button>
            </div>
        </form>
    </x-modal>
    @endif

    {{-- Modal impor CSV --}}
    @if ($canManage && $cfg['import'])
    <x-modal show="importModal" width="max-w-lg" title="Impor Data dari CSV">
        <form method="POST" action="{{ route($cfg['route'].'.import') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-900 dark:bg-emerald-500/10 dark:text-emerald-200">
                <p class="font-semibold">Cara impor</p>
                <ol class="mt-1 list-decimal space-y-0.5 pl-5">
                    <li>Unduh <a href="{{ route($cfg['route'].'.template') }}" class="font-semibold underline">template CSV</a> lalu isi datanya.</li>
                    <li>Simpan sebagai CSV (pemisah titik koma <code>;</code> atau koma).</li>
                    <li>Pilih berkas di bawah, lalu klik Impor. Baris yang tidak valid akan dilewati.</li>
                </ol>
            </div>
            <div>
                <label class="label" for="import_file">Berkas CSV</label>
                <input id="import_file" type="file" name="file" accept=".csv,text/csv" required class="block w-full text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">
                @error('file')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn btn-secondary" @click="importModal = false">Batal</button>
                <button class="btn btn-primary"><x-icon name="upload" class="size-4" /> Impor</button>
            </div>
        </form>
    </x-modal>
    @endif
</div>
@endsection
