@extends('layouts.app')
@section('title', 'Formulir Pendaftaran')

@section('content')
@php
    $v = fn ($f) => old($f, $a->{$f} instanceof \Carbon\CarbonInterface ? $a->{$f}->format('Y-m-d') : $a->{$f});
    $trackCodes = $tracks->pluck('code', 'id');
    $stepErrors = [
        1 => ['full_name', 'nisn', 'nik', 'gender', 'birth_place', 'birth_date', 'religion', 'phone', 'photo'],
        2 => ['address', 'village', 'district', 'city', 'postal_code', 'distance_km', 'school_origin', 'school_npsn', 'school_grad_year', 'avg_score', 'achievement_title', 'achievement_level'],
        3 => ['father_name', 'father_job', 'mother_name', 'mother_job', 'guardian_name', 'parent_phone', 'parent_income'],
        4 => ['track_id', 'major_id', 'major2_id'],
    ];
    $startStep = 1;
    foreach ($stepErrors as $n => $fields) { foreach ($fields as $f) { if ($errors->has($f)) { $startStep = $n; break 2; } } }
@endphp
<x-page-header title="Formulir Pendaftaran" subtitle="Isi data dengan benar sesuai dokumen asli. Anda dapat menyimpan draft kapan saja." />

@if (! $editable)
    <div class="mb-6 rounded-2xl bg-sky-50 p-4 text-sm text-sky-800 ring-1 ring-sky-200 dark:bg-sky-500/10 dark:text-sky-200 dark:ring-sky-500/30"><b>Formulir terkunci.</b> Pendaftaran sudah dikirim ({{ $a->statusLabel() }}). Perubahan hanya dapat dilakukan bila panitia meminta perbaikan.</div>
@endif

<form method="POST" action="{{ route('portal.form.save') }}" enctype="multipart/form-data"
    x-data="{ step: {{ $startStep }}, track: '{{ $v('track_id') }}', major: '{{ $v('major_id') }}', codes: @js($trackCodes), seats: @js($seats), level: '{{ $v('achievement_level') ?: 'none' }}',
        get isZonasi() { return (this.codes[this.track] || '').toUpperCase().includes('ZONASI'); },
        get isPrestasi() { return (this.codes[this.track] || '').toUpperCase().includes('PRESTASI'); },
        left(m) { return (this.seats[this.track] || {})[m]; } }">
    @csrf
    <fieldset @disabled(! $editable) class="min-w-0">
    {{-- Tab langkah --}}
    <div class="card mb-6 p-2"><div class="grid grid-cols-2 gap-1 sm:grid-cols-4">
        @foreach ([1 => ['Data Diri', 'user-round'], 2 => ['Alamat & Sekolah', 'school'], 3 => ['Orang Tua', 'users'], 4 => ['Pilihan', 'target']] as $n => [$label, $ic])
            <button type="button" @click="step = {{ $n }}" class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold transition"
                :class="step === {{ $n }} ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-md' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-white/5'">
                <x-icon :name="$ic" class="size-4" /><span>{{ $n }}. {{ $label }}</span></button>
        @endforeach
    </div></div>

    <div class="card card-pad">
        {{-- 1. Data diri --}}
        <div x-show="step === 1" class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2 flex items-center gap-4">
                @if ($a->photoUrl())<img src="{{ $a->photoUrl() }}" class="size-20 rounded-2xl object-cover ring-1 ring-slate-200" alt="">@else<span class="tone-slate tile size-20 rounded-2xl"><x-icon name="user-round" class="size-9" /></span>@endif
                <div class="flex-1"><label class="label">Pas Foto (3×4, latar polos)</label><input type="file" name="photo" accept="image/png,image/jpeg,image/webp" class="block w-full text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">@error('photo')<p class="error-text">{{ $message }}</p>@enderror</div>
            </div>
            <x-input name="full_name" label="Nama Lengkap (sesuai ijazah)" :value="$v('full_name')" required span="2" />
            <x-input name="nisn" label="NISN" :value="$v('nisn')" hint="8–12 digit angka" inputmode="numeric" />
            <x-input name="nik" label="NIK" :value="$v('nik')" hint="16 digit sesuai Kartu Keluarga" inputmode="numeric" />
            <x-select name="gender" label="Jenis Kelamin"><option value="">— Pilih —</option><option value="L" @selected($v('gender') === 'L')>Laki-laki</option><option value="P" @selected($v('gender') === 'P')>Perempuan</option></x-select>
            <x-select name="religion" label="Agama"><option value="">— Pilih —</option>@foreach ($religions as $r)<option @selected($v('religion') === $r)>{{ $r }}</option>@endforeach</x-select>
            <x-input name="birth_place" label="Tempat Lahir" :value="$v('birth_place')" />
            <x-input name="birth_date" type="date" label="Tanggal Lahir" :value="$v('birth_date')" />
            <x-input name="phone" label="No. HP / WhatsApp" :value="$v('phone')" />
        </div>

        {{-- 2. Alamat & sekolah --}}
        <div x-show="step === 2" x-cloak class="grid gap-4 sm:grid-cols-2">
            <x-textarea name="address" label="Alamat Lengkap (jalan, RT/RW)" :value="$v('address')" span="2" rows="2" />
            <x-input name="village" label="Kelurahan / Desa" :value="$v('village')" />
            <x-input name="district" label="Kecamatan" :value="$v('district')" />
            <x-input name="city" label="Kota / Kabupaten" :value="$v('city')" />
            <x-input name="postal_code" label="Kode Pos" :value="$v('postal_code')" />
            <div x-show="isZonasi"><x-input name="distance_km" type="number" step="0.01" label="Jarak rumah ke sekolah (km)" :value="$v('distance_km')" hint="Wajib untuk jalur zonasi. Semakin dekat, semakin diutamakan." /></div>
            <div class="sm:col-span-2 mt-2 border-t border-slate-100 pt-4 dark:border-white/[0.06]"><h4 class="text-xs font-bold tracking-wider text-emerald-700 uppercase dark:text-emerald-400">Sekolah Asal & Nilai</h4></div>
            <x-input name="school_origin" label="Nama Sekolah Asal (SMP/MTs)" :value="$v('school_origin')" span="2" />
            <x-input name="school_npsn" label="NPSN Sekolah Asal" :value="$v('school_npsn')" />
            <x-input name="school_grad_year" type="number" label="Tahun Lulus" :value="$v('school_grad_year') ?: date('Y')" />
            <x-input name="avg_score" type="number" step="0.01" label="Rata-rata Nilai Rapor (0–100)" :value="$v('avg_score')" hint="Rata-rata semester 1–5." />
            <div class="sm:col-span-2" x-show="isPrestasi || level !== 'none'">
                <div class="grid gap-4 sm:grid-cols-2 rounded-xl bg-emerald-50/60 p-4 dark:bg-emerald-500/5">
                    <x-select name="achievement_level" label="Tingkat Prestasi Tertinggi" x-model="level">@foreach ($levels as $k => [$l])<option value="{{ $k }}" @selected($v('achievement_level') === $k)>{{ $l }}</option>@endforeach</x-select>
                    <x-input name="achievement_title" label="Nama Prestasi / Juara" :value="$v('achievement_title')" hint="Wajib untuk jalur prestasi. Unggah sertifikat di menu Dokumen." />
                </div>
            </div>
            <div class="sm:col-span-2" x-show="!isPrestasi && level === 'none'"><button type="button" class="text-xs font-semibold text-emerald-600 hover:underline" @click="level = 'sekolah'">+ Saya memiliki prestasi (opsional, menambah nilai)</button></div>
        </div>

        {{-- 3. Orang tua --}}
        <div x-show="step === 3" x-cloak class="grid gap-4 sm:grid-cols-2">
            <x-input name="father_name" label="Nama Ayah" :value="$v('father_name')" />
            <x-input name="father_job" label="Pekerjaan Ayah" :value="$v('father_job')" />
            <x-input name="mother_name" label="Nama Ibu" :value="$v('mother_name')" />
            <x-input name="mother_job" label="Pekerjaan Ibu" :value="$v('mother_job')" />
            <x-input name="guardian_name" label="Nama Wali (bila ada)" :value="$v('guardian_name')" />
            <x-input name="parent_phone" label="No. HP Orang Tua / Wali" :value="$v('parent_phone')" />
            <x-select name="parent_income" label="Penghasilan Orang Tua / bulan"><option value="">— Pilih —</option>@foreach ($incomes as $i)<option @selected($v('parent_income') === $i)>{{ $i }}</option>@endforeach</x-select>
        </div>

        {{-- 4. Pilihan --}}
        <div x-show="step === 4" x-cloak class="space-y-5">
            <div>
                <label class="label">Jalur Pendaftaran <span class="text-rose-500">*</span></label>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($tracks as $t)
                        <label class="flex cursor-pointer gap-3 rounded-xl p-4 ring-1 ring-slate-200 transition dark:ring-white/10" :class="track == '{{ $t->id }}' ? 'bg-emerald-50 !ring-2 !ring-emerald-500 dark:bg-emerald-500/10' : 'hover:bg-slate-50 dark:hover:bg-white/5'">
                            <input type="radio" name="track_id" value="{{ $t->id }}" x-model="track" class="mt-1 accent-emerald-600" @checked($v('track_id') == $t->id)>
                            <span><span class="block font-semibold text-slate-900 dark:text-white">{{ $t->name }}</span><span class="block text-xs text-slate-500">{{ $t->description }}</span></span>
                        </label>
                    @endforeach
                </div>
                @error('track_id')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="label" for="major_id">Pilihan Jurusan 1 <span class="text-rose-500">*</span></label>
                    <select id="major_id" name="major_id" x-model="major" class="input {{ $errors->has('major_id') ? 'has-error' : '' }}"><option value="">— Pilih jurusan —</option>@foreach ($majors as $m)<option value="{{ $m->id }}" @selected($v('major_id') == $m->id)>{{ $m->name }}</option>@endforeach</select>
                    <p class="hint" x-show="track && major && left(major) !== undefined" x-cloak>Sisa kursi jalur ini: <b x-text="left(major)"></b></p>
                    @error('major_id')<p class="error-text">{{ $message }}</p>@enderror</div>
                <x-select name="major2_id" label="Pilihan Jurusan 2 (opsional)" hint="Dipertimbangkan bila pilihan 1 penuh."><option value="">— Tidak ada —</option>@foreach ($majors as $m)<option value="{{ $m->id }}" @selected($v('major2_id') == $m->id)>{{ $m->name }}</option>@endforeach</x-select>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between dark:border-white/[0.06]">
            <div class="flex gap-2">
                <button type="button" class="btn btn-secondary" x-show="step > 1" @click="step--"><x-icon name="arrow-left" class="size-4" /> Sebelumnya</button>
                <button type="button" class="btn btn-secondary" x-show="step < 4" @click="step++">Berikutnya <x-icon name="arrow-right" class="size-4" /></button>
            </div>
            @if ($editable)<button class="btn btn-primary"><x-icon name="save" class="size-4" /> Simpan Draft</button>@endif
        </div>
    </div>
    </fieldset>
</form>

@if ($editable)
<div class="card card-pad mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div><h3 class="card-title">Siap mengirim pendaftaran?</h3><p class="text-sm text-slate-500">Simpan draft terlebih dahulu, pastikan dokumen wajib sudah diunggah, lalu kirim. Setelah dikirim, data dikunci untuk diverifikasi panitia.</p></div>
    <form method="POST" action="{{ route('portal.submit') }}" data-confirm="Kirim pendaftaran sekarang? Data tidak dapat diubah setelah dikirim, kecuali panitia meminta perbaikan." data-confirm-title="Kirim Pendaftaran" data-confirm-button="Ya, kirim" data-confirm-tone="primary">@csrf
        <button class="btn btn-success"><x-icon name="send" class="size-4" /> Kirim Pendaftaran</button></form>
</div>
@endif
@endsection
