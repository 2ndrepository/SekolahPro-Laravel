@extends('layouts.app')
@section('title', 'Pengaturan Sekolah')

@section('content')
@php $val = fn ($k) => old($k, setting($k)); @endphp
<x-page-header title="Pengaturan Sekolah" subtitle="Identitas sekolah, tampilan website, aturan PPDB, dan aturan perpustakaan." />

<form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" x-data="{ tab: 'school' }">
    @csrf @method('PUT')
    <div class="mb-5 flex flex-wrap gap-1 rounded-xl bg-slate-200/60 p-1 dark:bg-white/[0.06]">
        @foreach (['school' => 'Profil Sekolah', 'web' => 'Website', 'ppdb' => 'PPDB', 'library' => 'Perpustakaan', 'system' => 'Sistem'] as $k => $l)
            <button type="button" @click="tab = '{{ $k }}'" class="rounded-lg px-4 py-1.5 text-sm font-semibold transition" :class="tab === '{{ $k }}' ? 'bg-white text-slate-900 shadow dark:bg-white/10 dark:text-white' : 'text-slate-500'">{{ $l }}</button>
        @endforeach
    </div>

    <div class="card card-pad max-w-4xl">
        <div x-show="tab === 'school'" class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2 flex items-center gap-4">
                @if (setting('logo'))<img src="{{ upload_url(setting('logo')) }}" class="size-16 rounded-xl bg-slate-50 object-contain p-1 ring-1 ring-slate-200" alt="">@else<span class="tone-emerald tile size-16 rounded-xl"><x-icon name="graduation-cap" class="size-8" /></span>@endif
                <div class="flex-1"><label class="label">Logo Sekolah</label><input type="file" name="logo" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">
                    @if (setting('logo'))<label class="mt-1.5 flex items-center gap-2 text-xs text-slate-500"><input type="checkbox" name="remove_logo" value="1" class="check"> Hapus logo</label>@endif @error('logo')<p class="error-text">{{ $message }}</p>@enderror</div>
            </div>
            <x-input name="school_name" label="Nama Sekolah" :value="$val('school_name')" required span="2" />
            <x-input name="school_tagline" label="Tagline / Motto" :value="$val('school_tagline')" span="2" />
            <x-input name="school_npsn" label="NPSN" :value="$val('school_npsn')" />
            <x-input name="school_accreditation" label="Akreditasi" :value="$val('school_accreditation')" />
            <x-input name="school_founded" label="Tahun Berdiri" :value="$val('school_founded')" />
            <x-input name="school_city" label="Kota (untuk tanda tangan surat)" :value="$val('school_city')" />
            <x-textarea name="school_address" label="Alamat" :value="$val('school_address')" span="2" rows="2" />
            <x-input name="school_phone" label="Telepon" :value="$val('school_phone')" />
            <x-input name="school_email" type="email" label="Email" :value="$val('school_email')" />
            <x-input name="school_whatsapp" label="WhatsApp (format 62…)" :value="$val('school_whatsapp')" hint="Tanpa tanda +, contoh 6281234567890" />
            <x-input name="headmaster_name" label="Nama Kepala Sekolah" :value="$val('headmaster_name')" />
            <x-input name="headmaster_nip" label="NIP Kepala Sekolah" :value="$val('headmaster_nip')" />
        </div>

        <div x-show="tab === 'web'" x-cloak class="grid gap-4 sm:grid-cols-2">
            <x-textarea name="running_text" label="Teks Berjalan (bar atas website)" :value="$val('running_text')" span="2" rows="2" />
            <x-textarea name="headmaster_greeting" label="Sambutan Kepala Sekolah" :value="$val('headmaster_greeting')" span="2" rows="4" />
            <x-textarea name="vision" label="Visi" :value="$val('vision')" span="2" rows="2" />
            <x-textarea name="mission" label="Misi (satu per baris)" :value="$val('mission')" span="2" rows="4" />
            <x-input name="social_facebook" label="Facebook (URL)" :value="$val('social_facebook')" />
            <x-input name="social_instagram" label="Instagram (URL)" :value="$val('social_instagram')" />
            <x-input name="social_youtube" label="YouTube (URL)" :value="$val('social_youtube')" />
            <x-input name="map_embed" label="Tautan Embed Google Maps" :value="$val('map_embed')" hint="Maps → Bagikan → Sematkan peta → salin nilai src pada iframe." />
        </div>

        <div x-show="tab === 'ppdb'" x-cloak class="grid gap-4 sm:grid-cols-2">
            <label class="sm:col-span-2 flex cursor-pointer items-center gap-3 rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-900 dark:bg-emerald-500/10 dark:text-emerald-200"><input type="checkbox" name="ppdb_open" value="1" class="check" @checked(old('ppdb_open', setting('ppdb_open')) == '1')> Saklar utama: pendaftaran PPDB dibuka (jeda semua gelombang bila dimatikan)</label>
            <label class="sm:col-span-2 flex cursor-pointer items-center gap-3 text-sm font-medium text-slate-700 dark:text-slate-300"><input type="checkbox" name="ppdb_require_fee_verify" value="1" class="check" @checked(old('ppdb_require_fee_verify', setting('ppdb_require_fee_verify')) == '1')> Verifikasi berkas mensyaratkan biaya pendaftaran sudah lunas</label>
            <x-input name="ppdb_weight_rapor" type="number" label="Bobot Nilai Rapor (%)" :value="$val('ppdb_weight_rapor')" required />
            <x-input name="ppdb_weight_test" type="number" label="Bobot Nilai Tes (%)" :value="$val('ppdb_weight_test')" required hint="Bila tidak ada nilai tes, nilai akhir memakai rapor saja." />
            <x-input name="ppdb_waitlist_percent" type="number" label="Cadangan (% dari kuota)" :value="$val('ppdb_waitlist_percent')" required />
            <x-textarea name="ppdb_info" label="Pengantar Informasi PPDB (tampil di website)" :value="$val('ppdb_info')" span="2" rows="3" />
        </div>

        <div x-show="tab === 'library'" x-cloak class="grid gap-4 sm:grid-cols-2">
            <x-input name="library_loan_days" type="number" label="Lama Pinjam (hari)" :value="$val('library_loan_days')" required />
            <x-input name="library_max_items" type="number" label="Maks. Buku Dipinjam per Peminjam" :value="$val('library_max_items')" required />
            <x-input name="library_max_renew" type="number" label="Maks. Perpanjangan" :value="$val('library_max_renew')" required />
            <x-input name="library_fine_per_day" type="number" label="Denda per Hari (Rp)" :value="$val('library_fine_per_day')" required />
        </div>

        <div x-show="tab === 'system'" x-cloak class="grid gap-4 sm:grid-cols-2">
            <x-input name="per_page" type="number" label="Baris per Halaman (tabel)" :value="$val('per_page')" required />
            <div class="sm:col-span-2 rounded-xl bg-slate-50 p-4 text-sm text-slate-600 dark:bg-white/5 dark:text-slate-300">
                <p class="font-semibold text-slate-800 dark:text-slate-100">Informasi Sistem</p>
                <p class="mt-1">Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }} · Zona waktu {{ config('app.timezone') }} · Lingkungan {{ config('app.env') }}</p>
                <p class="mt-1">Pengaturan SEO (judul, deskripsi, Google Analytics) ada di menu <a href="{{ route('seo.index') }}" class="font-semibold text-emerald-700 underline">SEO</a>.</p>
            </div>
        </div>

        <div class="mt-6 flex justify-end border-t border-slate-100 pt-5 dark:border-white/[0.06]"><button class="btn btn-primary"><x-icon name="save" class="size-4" /> Simpan Pengaturan</button></div>
    </div>
</form>
@endsection
