@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<x-page-header title="Profil Saya" subtitle="Perbarui data diri, foto, dan password akun Anda." />

<div class="grid gap-6 lg:grid-cols-3">
    <div class="card card-pad h-fit text-center">
        @if ($user->avatarUrl())<img src="{{ $user->avatarUrl() }}" class="mx-auto size-28 rounded-full object-cover ring-4 ring-emerald-100 dark:ring-emerald-500/20" alt="">
        @else<span class="tone-{{ $user->roleColor() }} tile tile-solid mx-auto size-28 !rounded-full text-3xl font-bold">{{ $user->initials() }}</span>@endif
        <h2 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">{{ $user->name }}</h2>
        <p class="text-sm text-slate-500">{{ $user->email }}</p>
        <x-badge :tone="$user->roleColor()" class="mt-3">{{ $user->roleLabel() }}</x-badge>
        <p class="mt-4 text-sm text-slate-500">{{ config("permissions.roles.{$user->role}.desc") }}</p>
        <p class="mt-4 border-t border-slate-100 pt-4 text-xs text-slate-400 dark:border-white/[0.06]">Login terakhir: {{ $user->last_login_at?->diffForHumans() ?? '—' }}</p>
    </div>

    <div class="space-y-6 lg:col-span-2">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card card-pad">
            @csrf @method('PUT')
            <h2 class="card-title mb-5">Data Diri</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="name" label="Nama Lengkap" :value="$user->name" required />
                <x-input name="email" type="email" label="Email" :value="$user->email" required />
                <x-input name="phone" label="No. Telepon" :value="$user->phone" />
                <div><label class="label">Foto Profil</label><input type="file" name="avatar" accept="image/*" class="input !py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-emerald-700">
                    @error('avatar')<p class="error-text">{{ $message }}</p>@enderror</div>
            </div>
            <div class="mt-5 flex justify-end"><button class="btn btn-primary"><x-icon name="check" class="size-4" /> Simpan Profil</button></div>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="card card-pad">
            @csrf @method('PUT')
            <h2 class="card-title mb-5">Ganti Kata sandi</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="current_password" type="password" label="Kata sandi Saat Ini" span="2" required autocomplete="current-password" />
                <x-input name="password" type="password" label="Kata sandi Baru" required hint="Minimal 6 karakter." autocomplete="new-password" />
                <x-input name="password_confirmation" type="password" label="Ulangi Kata sandi Baru" required autocomplete="new-password" />
            </div>
            <div class="mt-5 flex justify-end"><button class="btn btn-primary"><x-icon name="lock-keyhole" class="size-4" /> Ganti Kata sandi</button></div>
        </form>
    </div>
</div>
@endsection
