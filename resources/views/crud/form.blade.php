@extends('layouts.app')
@section('title', ($model ? 'Ubah ' : 'Tambah ').ucfirst($cfg['singular']))

@section('content')
@php $hasFile = collect($cfg['fields'])->whereIn('type', ['image', 'file'])->count() > 0; @endphp
<x-page-header :title="($model ? 'Ubah ' : 'Tambah ').ucfirst($cfg['singular'])" :subtitle="$cfg['subtitle']" :back="route($cfg['route'].'.index')" />

<form method="POST" action="{{ $model ? route($cfg['route'].'.update', $model->getKey()) : route($cfg['route'].'.store') }}" @if ($hasFile) enctype="multipart/form-data" @endif
    x-data="{ form: @js($values) }" class="card card-pad max-w-5xl space-y-5 animate-fade-up">
    @csrf
    @if ($model) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-2">
        @foreach ($cfg['fields'] as $f)
            @include('crud._field', ['f' => $f, 'opts' => $options[$f['name'] ?? ''] ?? []])
        @endforeach
    </div>
    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-white/[0.06]">
        <a href="{{ route($cfg['route'].'.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary"><x-icon name="check" class="size-4" /> Simpan</button>
    </div>
</form>
@endsection
