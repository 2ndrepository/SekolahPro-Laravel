@extends('layouts.app')
@section('title', $a->full_name)

@section('content')
@php
    $stat = $a->status;
    $row = fn ($label, $value) => '<div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">'.e($label).'</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">'.($value !== null && $value !== '' ? e($value) : '—').'</dd></div>';
@endphp
<div x-data="{ edit: false }">
<x-page-header :title="$a->full_name" :subtitle="($a->registration_no ?: 'Draft').' · TA '.$a->year?->name.' · '.$a->batch?->name" :back="route('applicants.index')">
    <x-slot:actions>
        <x-badge :tone="$a->statusTone()" dot class="!px-3 !py-1.5 !text-sm">{{ $a->statusLabel() }}</x-badge>
        @if ($a->phone)<a href="{{ wa_link($a->phone, 'Halo '.$a->full_name.', kami dari panitia PPDB '.setting('school_name').'.') }}" target="_blank" class="btn btn-secondary"><x-icon name="phone" class="size-4" /> WhatsApp</a>@endif
        <a href="{{ route('applicants.print', $a->id) }}" target="_blank" class="btn btn-secondary"><x-icon name="printer" class="size-4" /> Cetak Formulir</a>
        @if ($canVerify)<button type="button" class="btn btn-secondary" @click="edit = true"><x-icon name="pencil" class="size-4" /> Koreksi Data</button>@endif
    </x-slot:actions>
</x-page-header>

<div class="grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        {{-- Ringkas --}}
        <div class="card card-pad flex flex-col gap-5 sm:flex-row sm:items-center">
            @if ($a->photoUrl())<img src="{{ $a->photoUrl() }}" class="size-24 rounded-2xl object-cover ring-1 ring-slate-200" alt="">
            @else<span class="tone-emerald tile size-24 rounded-2xl text-2xl font-bold">{{ $a->initials() }}</span>@endif
            <dl class="grid flex-1 grid-cols-2 gap-4 sm:grid-cols-4">
                {!! $row('Jalur', $a->track?->name) !!}
                {!! $row('Jurusan Pilihan 1', $a->major?->name) !!}
                {!! $row('Jurusan Pilihan 2', $a->major2?->name) !!}
                {!! $row('Nilai Akhir', $a->final_score) !!}
            </dl>
        </div>

        <div class="card card-pad">
            <h3 class="card-title mb-4">Data Pribadi</h3>
            <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {!! $row('NISN', $a->nisn) !!}{!! $row('NIK', $a->nik) !!}{!! $row('Jenis Kelamin', gender_label($a->gender)) !!}
                {!! $row('Tempat, Tgl Lahir', trim(($a->birth_place ?? '').', '.($a->birth_date ? tgl($a->birth_date, 'd F Y') : ''), ', ')) !!}{!! $row('Agama', $a->religion) !!}{!! $row('No. HP', $a->phone) !!}
                {!! $row('Email', $a->email) !!}
                <div class="sm:col-span-2">{!! $row('Alamat', trim($a->address.' '.$a->village.' '.$a->district.' '.$a->city.' '.$a->postal_code)) !!}</div>
                {!! $row('Jarak ke Sekolah', $a->distance_km !== null ? $a->distance_km.' km' : null) !!}
            </dl>
        </div>

        <div class="card card-pad">
            <h3 class="card-title mb-4">Sekolah Asal & Nilai</h3>
            <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {!! $row('Asal Sekolah', $a->school_origin) !!}{!! $row('NPSN', $a->school_npsn) !!}{!! $row('Tahun Lulus', $a->school_grad_year) !!}
                {!! $row('Rata-rata Rapor', $a->avg_score) !!}{!! $row('Nilai Tes Seleksi', $a->test_score) !!}{!! $row('Nilai Akhir', $a->final_score) !!}
                <div class="sm:col-span-2">{!! $row('Prestasi', $a->achievement_title ? $a->achievement_title.' — tingkat '.$a->levelLabel() : null) !!}</div>
            </dl>
        </div>

        <div class="card card-pad">
            <h3 class="card-title mb-4">Data Orang Tua / Wali</h3>
            <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {!! $row('Nama Ayah', $a->father_name) !!}{!! $row('Pekerjaan Ayah', $a->father_job) !!}{!! $row('Nama Ibu', $a->mother_name) !!}
                {!! $row('Pekerjaan Ibu', $a->mother_job) !!}{!! $row('Wali', $a->guardian_name) !!}{!! $row('HP Orang Tua', $a->parent_phone) !!}{!! $row('Penghasilan', $a->parent_income) !!}
            </dl>
        </div>

        {{-- Dokumen --}}
        <div class="card">
            <div class="flex items-center justify-between p-5 pb-3"><h3 class="card-title">Dokumen Persyaratan</h3>
                <span class="text-xs text-slate-500">{{ $docs['uploaded']->count() }}/{{ $docs['types']->count() }} diunggah</span></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Dokumen</th><th>Berkas</th><th>Status</th>@if ($canVerify)<th class="text-right">Validasi</th>@endif</tr></thead>
                    <tbody>
                    @foreach ($docs['types'] as $t)
                        @php $d = $docs['uploaded'][$t->id] ?? null; @endphp
                        <tr>
                            <td><p class="font-medium text-slate-800 dark:text-slate-100">{{ $t->name }}</p><p class="text-xs text-slate-500">{{ $t->is_required ? 'Wajib' : 'Opsional' }}</p></td>
                            <td>@if ($d)<a href="{{ route('applicants.document.view', $d->id) }}" target="_blank" class="inline-flex items-center gap-1 text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-400"><x-icon name="eye" class="size-4" /> Lihat</a><p class="max-w-[12rem] truncate text-xs text-slate-500">{{ $d->original_name }}</p>@else<span class="text-xs text-rose-500">Belum diunggah</span>@endif</td>
                            <td>@if ($d)<x-badge :tone="$d->statusTone()" dot>{{ $d->statusLabel() }}</x-badge>@if ($d->note)<p class="mt-1 max-w-[14rem] text-xs text-rose-600">{{ $d->note }}</p>@endif @else — @endif</td>
                            @if ($canVerify)
                            <td class="text-right">
                                @if ($d)
                                <form method="POST" action="{{ route('applicants.document', [$a->id, $d->id]) }}" class="inline-flex items-center gap-1" x-data="{ s: '{{ $d->status }}', note: '' }">
                                    @csrf
                                    <input type="hidden" name="status" :value="s"><input type="text" name="note" x-model="note" x-show="s === 'invalid'" x-cloak placeholder="Alasan…" class="input !w-36 !py-1.5 text-xs">
                                    <button type="submit" @click="s = 'valid'" class="btn btn-sm btn-success" title="Tandai valid"><x-icon name="check" class="size-3.5" /></button>
                                    <button type="submit" @click="if (s !== 'invalid') { $event.preventDefault(); s = 'invalid'; }" class="btn btn-sm btn-danger" title="Tandai tidak valid"><x-icon name="x" class="size-3.5" /></button>
                                </form>
                                @endif
                            </td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pembayaran --}}
        <div class="card">
            <div class="p-5 pb-3"><h3 class="card-title">Pembayaran</h3></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Tagihan</th><th class="num">Nominal</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($a->payments as $p)
                        <tr>
                            <td><p class="font-medium text-slate-800 dark:text-slate-100">{{ $p->type?->name }}</p><p class="font-mono text-xs text-slate-500">{{ $p->invoice_no }}</p></td>
                            <td class="num font-semibold">{{ rupiah($p->amount) }}</td>
                            <td><x-badge :tone="$p->statusTone()" dot>{{ $p->statusLabel() }}</x-badge></td>
                            <td class="text-right">@can('payments.view')<a href="{{ route('payments.show', $p->id) }}" class="btn-icon" title="Buka"><x-icon name="eye" class="size-4" /></a>@endcan</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-sm text-slate-500">Belum ada tagihan (muncul setelah pendaftaran dikirim bila biaya pendaftaran &gt; 0).</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Kolom aksi --}}
    <div class="space-y-6">
        @if ($canVerify && in_array($stat, ['submitted', 'revision', 'verified']))
        <div class="card card-pad" x-data="{ result: 'verified' }">
            <h3 class="card-title mb-1">Verifikasi Berkas</h3>
            <p class="mb-4 text-xs text-slate-500">Periksa data dan dokumen, lalu tetapkan hasil verifikasi.</p>
            <form method="POST" action="{{ route('applicants.verify', $a->id) }}" class="space-y-3">
                @csrf
                <div class="grid gap-2">
                    @foreach (['verified' => ['Terverifikasi / Lolos', 'check-check', 'emerald'], 'revision' => ['Perlu Perbaikan', 'pencil', 'amber'], 'rejected' => ['Tolak Pendaftaran', 'ban', 'rose']] as $k => [$l, $ic, $tn])
                        <label class="tone-{{ $tn }} flex cursor-pointer items-center gap-3 rounded-xl p-3 ring-1 ring-slate-200 transition dark:ring-white/10" :class="result === '{{ $k }}' ? 'ring-2 !ring-[color:var(--tone-solid)]' : ''">
                            <input type="radio" name="result" value="{{ $k }}" x-model="result" class="sr-only">
                            <span class="tile size-8"><x-icon :name="$ic" class="size-4" /></span><span class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $l }}</span>
                        </label>
                    @endforeach
                </div>
                <div><label class="label">Catatan <span x-show="result !== 'verified'" class="text-rose-500">*</span></label>
                    <textarea name="note" rows="3" class="input" placeholder="Contoh: foto KK buram, mohon unggah ulang."></textarea></div>
                <button class="btn btn-primary w-full"><x-icon name="check" class="size-4" /> Simpan Hasil</button>
            </form>
        </div>
        @endif

        <div class="card card-pad">
            <h3 class="card-title mb-3">Nilai Seleksi</h3>
            <div class="mb-3 grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-white/5"><p class="text-lg font-bold text-slate-900 dark:text-white">{{ $a->avg_score ?? '—' }}</p><p class="text-[11px] text-slate-500">Rapor</p></div>
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-white/5"><p class="text-lg font-bold text-slate-900 dark:text-white">{{ $a->test_score ?? '—' }}</p><p class="text-[11px] text-slate-500">Tes</p></div>
                <div class="rounded-xl bg-emerald-50 p-3 dark:bg-emerald-500/10"><p class="text-lg font-bold text-emerald-700 dark:text-emerald-300">{{ $a->final_score ?? '—' }}</p><p class="text-[11px] text-emerald-700/70">Akhir</p></div>
            </div>
            @if ($canSelect && in_array($stat, ['verified', 'accepted', 'waitlist', 'declined']))
            <form method="POST" action="{{ route('applicants.score', $a->id) }}" class="flex gap-2">@csrf
                <input type="number" name="test_score" step="0.01" min="0" max="100" value="{{ $a->test_score }}" placeholder="Nilai tes 0–100" class="input">
                <button class="btn btn-secondary">Simpan</button>
            </form>
            @endif
            <p class="hint">Nilai akhir = bobot rapor {{ setting('ppdb_weight_rapor') }}% + tes {{ setting('ppdb_weight_test') }}% + bonus prestasi.</p>
        </div>

        @if ($canSelect && in_array($stat, ['verified', 'accepted', 'waitlist', 'declined']))
        <div class="card card-pad">
            <h3 class="card-title mb-1">Keputusan Seleksi</h3>
            <p class="mb-3 text-xs text-slate-500">Koreksi manual atas hasil seleksi otomatis. Penerimaan dibatasi kuota.</p>
            <form method="POST" action="{{ route('applicants.decide', $a->id) }}" class="space-y-3">@csrf
                <select name="decision" class="input">
                    @foreach (['accepted' => 'Diterima', 'waitlist' => 'Cadangan', 'declined' => 'Tidak Diterima'] as $k => $l)<option value="{{ $k }}" @selected($stat === $k)>{{ $l }}</option>@endforeach
                </select>
                <input type="text" name="note" class="input" placeholder="Catatan keputusan (opsional)" value="{{ $a->decision_note }}">
                <button class="btn btn-primary w-full">Tetapkan</button>
            </form>
        </div>
        @endif

        @if ($canEnroll && $stat === 'accepted')
        <div class="card card-pad border-l-4 border-emerald-500">
            <h3 class="card-title mb-1">Daftar Ulang</h3>
            <p class="mb-3 text-xs text-slate-500">Jadikan pendaftar ini siswa (NIS dibuat otomatis). Biaya daftar ulang harus lunas.</p>
            <form method="POST" action="{{ route('applicants.enroll', $a->id) }}" class="space-y-3" data-confirm="Proses daftar ulang {{ $a->full_name }} dan jadikan sebagai siswa?" data-confirm-title="Daftar Ulang" data-confirm-button="Ya, proses" data-confirm-tone="primary">@csrf
                <select name="classroom_id" class="input"><option value="">— Tentukan kelas nanti —</option>
                    @foreach ($classrooms as $c)<option value="{{ $c->id }}" @disabled($c->active_students_count >= $c->capacity)>{{ $c->name }} ({{ $c->active_students_count }}/{{ $c->capacity }})</option>@endforeach
                </select>
                <button class="btn btn-success w-full"><x-icon name="graduation-cap" class="size-4" /> Proses Daftar Ulang</button>
            </form>
        </div>
        @endif

        @if ($a->student)
            <div class="card card-pad"><h3 class="card-title mb-2">Sudah Menjadi Siswa</h3>
                <p class="text-sm text-slate-600 dark:text-slate-300">NIS <b>{{ $a->student->nis }}</b> · {{ $a->student->classroom?->name ?? 'belum ada kelas' }}</p>
                @can('students.view')<a href="{{ route('students.show', $a->student->id) }}" class="btn btn-secondary btn-sm mt-3">Buka data siswa</a>@endcan</div>
        @endif

        @if ($a->verification_note)
            <div class="card card-pad border-l-4 border-amber-400"><h3 class="card-title mb-1">Catatan Verifikasi</h3><p class="text-sm text-slate-600 dark:text-slate-300">{{ $a->verification_note }}</p>
                <p class="mt-2 text-xs text-slate-500">oleh {{ $a->verifier?->name ?? '—' }} · {{ $a->verified_at ? tgl($a->verified_at, 'd M Y H:i') : '' }}</p></div>
        @endif

        <div class="card card-pad">
            <h3 class="card-title mb-4">Riwayat</h3>
            <ol class="relative space-y-4 border-l border-slate-200 pl-5 dark:border-white/10">
                @forelse ($a->histories as $h)
                    <li class="relative">
                        <span class="tone-{{ $h->tone() }} absolute -left-[1.62rem] top-1 size-2.5 rounded-full ring-4 ring-white dark:ring-[#0e1816]" style="background: var(--tone-solid)"></span>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $h->title }}</p>
                        @if ($h->note)<p class="text-xs text-slate-500">{{ $h->note }}</p>@endif
                        <p class="text-[11px] text-slate-400">{{ $h->created_at->translatedFormat('d M Y H:i') }} · {{ $h->user?->name ?? 'Sistem' }}</p>
                    </li>
                @empty<li class="text-sm text-slate-500">Belum ada riwayat.</li>@endforelse
            </ol>
        </div>
    </div>
</div>

{{-- Modal koreksi data --}}
@if ($canVerify)
<x-modal show="edit" width="max-w-2xl" title="Koreksi Data Pendaftar">
    <form method="POST" action="{{ route('applicants.update', $a->id) }}" class="space-y-4">@csrf @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="full_name" label="Nama Lengkap" :value="$a->full_name" required span="2" />
            <x-input name="nisn" label="NISN" :value="$a->nisn" />
            <x-input name="nik" label="NIK" :value="$a->nik" />
            <x-select name="gender" label="Jenis Kelamin"><option value="L" @selected($a->gender === 'L')>Laki-laki</option><option value="P" @selected($a->gender === 'P')>Perempuan</option></x-select>
            <x-input name="phone" label="No. HP" :value="$a->phone" />
            <x-input name="school_origin" label="Asal Sekolah" :value="$a->school_origin" />
            <x-input name="avg_score" type="number" step="0.01" label="Rata-rata Rapor" :value="$a->avg_score" />
            <x-input name="distance_km" type="number" step="0.01" label="Jarak ke sekolah (km)" :value="$a->distance_km" />
            <x-select name="achievement_level" label="Tingkat Prestasi">@foreach (\App\Models\Applicant::LEVELS as $k => [$l])<option value="{{ $k }}" @selected($a->achievement_level === $k)>{{ $l }}</option>@endforeach</x-select>
            <x-input name="achievement_title" label="Nama Prestasi" :value="$a->achievement_title" span="2" />
            <x-select name="track_id" label="Jalur" required>@foreach ($tracks as $id => $n)<option value="{{ $id }}" @selected($a->track_id == $id)>{{ $n }}</option>@endforeach</x-select>
            <x-select name="major_id" label="Jurusan Pilihan 1" required>@foreach ($majors as $id => $n)<option value="{{ $id }}" @selected($a->major_id == $id)>{{ $n }}</option>@endforeach</x-select>
            <x-select name="major2_id" label="Jurusan Pilihan 2"><option value="">— Tidak ada —</option>@foreach ($majors as $id => $n)<option value="{{ $id }}" @selected($a->major2_id == $id)>{{ $n }}</option>@endforeach</x-select>
        </div>
        <div class="flex justify-end gap-2 pt-2"><button type="button" class="btn btn-secondary" @click="edit = false">Batal</button><button class="btn btn-primary">Simpan</button></div>
    </form>
</x-modal>
@endif
</div>
@endsection
