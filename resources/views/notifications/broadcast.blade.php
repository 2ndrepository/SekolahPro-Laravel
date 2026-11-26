@extends('layouts.app')
@section('title', 'Kirim Pengumuman')

@section('content')
<x-page-header title="Kirim Pengumuman" subtitle="Kirim notifikasi dalam aplikasi ke seluruh pengguna pada role yang dipilih (termasuk pendaftar PPDB)." />

<form method="POST" action="{{ route('notifications.broadcast.send') }}" class="grid gap-6 lg:grid-cols-3" x-data="{ title: @js(old('title', '')), body: @js(old('body', '')), tone: '{{ old('tone', 'emerald') }}', picked: @js(old('roles', [])) }">
    @csrf
    <div class="card card-pad space-y-4 lg:col-span-2">
        <div><label class="label">Penerima <span class="text-rose-500">*</span></label>
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach ($roles as $k => $r)
                    <label class="tone-{{ $r['color'] }} flex cursor-pointer items-center gap-3 rounded-xl p-3 ring-1 ring-slate-200 dark:ring-white/10" :class="picked.includes('{{ $k }}') ? '!ring-2 !ring-[color:var(--tone-solid)] bg-[color:var(--tone-soft)]' : ''">
                        <input type="checkbox" name="roles[]" value="{{ $k }}" x-model="picked" class="check"><span class="min-w-0 flex-1"><span class="block text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $r['label'] }}</span><span class="text-xs text-slate-500">{{ $r['count'] }} pengguna aktif</span></span></label>
                @endforeach
            </div>@error('roles')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div><label class="label">Judul <span class="text-rose-500">*</span></label><input name="title" x-model="title" class="input {{ $errors->has('title') ? 'has-error' : '' }}" maxlength="150" required>@error('title')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div><label class="label">Isi Pesan</label><textarea name="body" x-model="body" rows="4" class="input" maxlength="1000"></textarea></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="label">Tautan tujuan (opsional)</label><input name="url" class="input" value="{{ old('url') }}" placeholder="/pendaftar/pembayaran"></div>
            <div><label class="label">Warna</label><select name="tone" x-model="tone" class="input"><option value="emerald">Hijau (info)</option><option value="sky">Biru</option><option value="amber">Kuning (penting)</option><option value="rose">Merah (mendesak)</option></select></div>
        </div>
        <div class="flex justify-end"><button class="btn btn-primary"><x-icon name="send" class="size-4" /> Kirim Pengumuman</button></div>
    </div>
    <div>
        <p class="label">Pratinjau</p>
        <div class="card p-4"><div class="flex items-start gap-3"><span class="tile size-10" :class="'tone-' + tone"><x-icon name="megaphone" class="size-5" /></span><div class="min-w-0"><p class="font-semibold text-slate-900 dark:text-white" x-text="title || 'Judul pengumuman'"></p><p class="text-sm text-slate-500" x-text="body || 'Isi pesan akan tampil di sini.'"></p><p class="mt-1 text-xs text-slate-400">baru saja</p></div></div></div>
    </div>
</form>
@endsection
