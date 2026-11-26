@extends('layouts.app')
@section('title', 'Seleksi & Pengumuman PPDB')

@section('content')
@php $verified = $statusCounts['verified'] ?? 0; @endphp
<x-page-header title="Seleksi & Pengumuman" subtitle="Seleksi otomatis berdasarkan nilai akhir dan kuota per jurusan & jalur. Hasil baru tampil ke pendaftar setelah diumumkan.">
    <x-slot:actions>
        <form method="GET" class="flex items-center gap-2">
            <select name="year" class="input !w-44" onchange="this.form.submit()">@foreach ($years as $y)<option value="{{ $y->id }}" @selected($year?->id === $y->id)>TA {{ $y->name }}</option>@endforeach</select>
        </form>
    </x-slot:actions>
</x-page-header>

@if (! $year)
    <div class="card"><x-empty icon="calendar-days" title="Belum ada tahun ajaran" text="Buat tahun ajaran dan gelombang PPDB terlebih dahulu." /></div>
@else
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
    <x-stat label="Terverifikasi" :value="$statusCounts['verified'] ?? 0" icon="check-check" tone="indigo" hint="menunggu seleksi" />
    <x-stat label="Diterima" :value="($statusCounts['accepted'] ?? 0) + ($statusCounts['enrolled'] ?? 0)" icon="party-popper" tone="emerald" :hint="($statusCounts['enrolled'] ?? 0).' sudah daftar ulang'" />
    <x-stat label="Cadangan" :value="$statusCounts['waitlist'] ?? 0" icon="clock" tone="orange" />
    <x-stat label="Tidak Diterima" :value="$statusCounts['declined'] ?? 0" icon="circle-x" tone="rose" />
    <x-stat label="Menunggu Verifikasi" :value="$statusCounts['submitted'] ?? 0" icon="inbox" tone="sky" />
</div>

@can('ppdb.select')
<div class="card card-pad mb-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h3 class="card-title">Proses Seleksi Otomatis</h3>
            <p class="mt-1 max-w-2xl text-sm text-slate-500">Pendaftar terverifikasi diurutkan per jurusan × jalur (nilai akhir tertinggi; jalur zonasi mengutamakan jarak terdekat), diterima sesuai sisa kuota, pilihan kedua dipertimbangkan, sisanya masuk cadangan atau tidak diterima. Gunakan <b>Pratinjau</b> sebelum menerapkan.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('selection.index', ['year' => $year->id, 'preview' => 1]) }}" class="btn btn-secondary"><x-icon name="eye" class="size-4" /> Pratinjau</a>
            <form method="POST" action="{{ route('selection.run') }}" data-confirm="Terapkan seleksi otomatis untuk TA {{ $year->name }}? Pendaftar terverifikasi, cadangan, dan tidak diterima akan dievaluasi ulang." data-confirm-title="Jalankan Seleksi" data-confirm-button="Ya, jalankan" data-confirm-tone="primary">@csrf
                <input type="hidden" name="year" value="{{ $year->id }}"><button class="btn btn-primary"><x-icon name="zap" class="size-4" /> Jalankan Seleksi</button></form>
            <form method="POST" action="{{ route('selection.reset') }}" data-confirm="Kembalikan seluruh hasil seleksi (diterima/cadangan/tidak diterima) menjadi Terverifikasi? Yang sudah daftar ulang tidak terpengaruh." data-confirm-title="Ulang Seleksi" data-confirm-button="Ya, kembalikan">@csrf
                <input type="hidden" name="year" value="{{ $year->id }}"><button class="btn btn-secondary"><x-icon name="rewind" class="size-4" /> Reset</button></form>
        </div>
    </div>

    @if ($plan)
        <div class="mt-5 overflow-hidden rounded-xl ring-1 ring-emerald-200 dark:ring-emerald-500/30">
            <div class="flex items-center gap-2 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-300"><x-icon name="eye" class="size-4" /> Pratinjau hasil ({{ $plan['pool'] }} kandidat) — belum disimpan</div>
            <div class="table-wrap"><table class="table">
                <thead><tr><th>Jurusan</th><th>Jalur</th><th class="num">Kuota</th><th class="num">Terisi</th><th class="num">Kandidat</th><th class="num">Diterima</th><th class="num">Cadangan</th><th class="num">Tidak</th></tr></thead>
                <tbody>@foreach ($plan['rows'] as $r)
                    <tr><td class="font-medium">{{ $r['major'] }}</td><td>{{ $r['track'] }}</td><td class="num">{{ $r['quota'] }}</td><td class="num">{{ $r['taken'] }}</td><td class="num">{{ $r['candidates'] }}</td>
                        <td class="num font-semibold text-emerald-600">{{ $r['accepted'] }}</td><td class="num text-orange-600">{{ $r['waitlist'] }}</td><td class="num text-rose-600">{{ $r['declined'] }}</td></tr>
                @endforeach</tbody>
            </table></div>
            @if ($plan['no_quota'] > 0)<p class="bg-amber-50 px-4 py-2 text-xs text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">⚠ {{ $plan['no_quota'] }} kandidat berada pada kombinasi jurusan/jalur yang belum memiliki kuota — otomatis tidak diterima/cadangan. Atur di menu Kuota Penerimaan.</p>@endif
        </div>
    @endif
</div>
@endcan

{{-- Pengumuman --}}
<div class="card card-pad mb-6">
    <h3 class="card-title mb-4">Pengumuman Hasil per Gelombang</h3>
    <div class="grid gap-3 md:grid-cols-2">
        @forelse ($batches as $b)
            <div class="flex items-center justify-between gap-3 rounded-xl p-4 ring-1 ring-slate-200 dark:ring-white/10">
                <div class="min-w-0">
                    <p class="font-semibold text-slate-900 dark:text-white">{{ $b->name }}</p>
                    <p class="text-xs text-slate-500">{{ $b->applicants_count }} pendaftar · jadwal pengumuman {{ $b->announcement_date ? tgl($b->announcement_date) : '—' }}</p>
                    @if ($b->is_announced)<x-badge tone="emerald" dot class="mt-2">Diumumkan {{ tgl($b->announced_at, 'd M Y H:i') }}</x-badge>@else<x-badge tone="slate" dot class="mt-2">Belum diumumkan</x-badge>@endif
                </div>
                @if ($canAnnounce)
                <form method="POST" action="{{ route('selection.announce', $b->id) }}" data-confirm="{{ $b->is_announced ? 'Batalkan pengumuman? Pendaftar tidak lagi melihat hasil seleksinya.' : 'Umumkan hasil seleksi gelombang ini? Seluruh pendaftar akan menerima notifikasi dan tagihan daftar ulang dibuat otomatis.' }}" data-confirm-title="{{ $b->is_announced ? 'Batalkan Pengumuman' : 'Umumkan Hasil' }}" data-confirm-button="Ya, lanjutkan" data-confirm-tone="primary">@csrf
                    <input type="hidden" name="publish" value="{{ $b->is_announced ? 0 : 1 }}">
                    <button class="btn {{ $b->is_announced ? 'btn-secondary' : 'btn-primary' }} btn-sm"><x-icon name="megaphone" class="size-4" /> {{ $b->is_announced ? 'Batalkan' : 'Umumkan' }}</button>
                </form>
                @endif
            </div>
        @empty<p class="text-sm text-slate-500">Belum ada gelombang pada tahun ajaran ini.</p>@endforelse
    </div>
</div>

{{-- Peringkat --}}
<div class="card">
    <form method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center dark:border-white/[0.06]">
        <input type="hidden" name="year" value="{{ $year->id }}">
        <h3 class="card-title flex-1">Peringkat Pendaftar</h3>
        <select name="status" class="input sm:w-44" onchange="this.form.submit()"><option value="">Semua Status</option>@foreach (['verified', 'accepted', 'waitlist', 'declined', 'enrolled'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ \App\Models\Applicant::STATUSES[$s][0] }}</option>@endforeach</select>
        <select name="major_id" class="input sm:w-44" onchange="this.form.submit()"><option value="">Semua Jurusan</option>@foreach ($majors as $id => $n)<option value="{{ $id }}" @selected(request('major_id') == $id)>{{ $n }}</option>@endforeach</select>
        <select name="track_id" class="input sm:w-44" onchange="this.form.submit()"><option value="">Semua Jalur</option>@foreach ($tracks as $id => $n)<option value="{{ $id }}" @selected(request('track_id') == $id)>{{ $n }}</option>@endforeach</select>
    </form>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>#</th><th>Pendaftar</th><th>Jurusan / Jalur</th><th class="num">Rapor</th><th class="num">Tes</th><th class="num">Akhir</th><th class="num">Jarak</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($ranking as $a)
            <tr>
                <td class="text-slate-500">{{ $a->rank ?? '—' }}</td>
                <td><a href="{{ route('applicants.show', $a->id) }}" class="font-semibold text-slate-900 hover:text-emerald-600 dark:text-white">{{ $a->full_name }}</a><p class="font-mono text-xs text-slate-500">{{ $a->registration_no }}</p></td>
                <td>{{ $a->major?->name }}<p class="text-xs text-slate-500">{{ $a->track?->name }}</p></td>
                <td class="num">{{ $a->avg_score }}</td><td class="num">{{ $a->test_score ?? '—' }}</td><td class="num font-bold text-slate-900 dark:text-white">{{ $a->final_score }}</td>
                <td class="num">{{ $a->distance_km !== null ? $a->distance_km.' km' : '—' }}</td>
                <td><x-badge :tone="$a->statusTone()" dot>{{ $a->statusLabel() }}</x-badge></td>
            </tr>
        @empty
            <tr><td colspan="8"><x-empty icon="clipboard-check" title="Belum ada pendaftar terverifikasi" text="Verifikasi berkas pendaftar terlebih dahulu agar masuk ke proses seleksi." /></td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $ranking->links() }}
</div>
@endif
@endsection
