@extends('layouts.app')
@section('title', 'Portal Pendaftar')

@section('content')
@php $done = collect($steps)->where(1, true)->count(); @endphp
<x-page-header :title="'Halo, '.explode(' ', $a->full_name)[0].' 👋'" :subtitle="'Portal PPDB '.setting('school_name').' · TA '.$a->year?->name.' · '.$a->batch?->name">
    <x-slot:actions>
        <x-badge :tone="\App\Models\Applicant::STATUSES[$public][1]" dot class="!px-3 !py-1.5 !text-sm">{{ \App\Models\Applicant::STATUSES[$public][0] }}</x-badge>
        @if ($a->registration_no)<span class="rounded-lg bg-slate-100 px-3 py-1.5 font-mono text-sm font-semibold text-slate-700 dark:bg-white/10 dark:text-slate-200">{{ $a->registration_no }}</span>@endif
    </x-slot:actions>
</x-page-header>

{{-- Stepper --}}
<div class="card card-pad mb-6 overflow-x-auto">
    <ol class="flex min-w-[40rem] items-start justify-between gap-2">
        @foreach ($steps as $i => [$label, $ok, $icon])
            <li class="relative flex flex-1 flex-col items-center text-center">
                @if (! $loop->last)<span class="absolute top-5 left-1/2 h-0.5 w-full {{ $steps[$i + 1][1] || $ok ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-white/10' }}"></span>@endif
                <span class="relative z-10 flex size-10 items-center justify-center rounded-full ring-4 ring-white dark:ring-[#0e1816] {{ $ok ? 'bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/30' : 'bg-slate-100 text-slate-400 dark:bg-white/10' }}">
                    <x-icon :name="$ok ? 'check' : $icon" class="size-5" />
                </span>
                <span class="mt-2 text-xs font-semibold {{ $ok ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-500' }}">{{ $label }}</span>
            </li>
        @endforeach
    </ol>
    <div class="mt-5 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10"><div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all" style="width: {{ round($done / count($steps) * 100) }}%"></div></div>
    <p class="mt-2 text-right text-xs text-slate-500">{{ $done }} dari {{ count($steps) }} tahap selesai</p>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        {{-- Kartu status kontekstual --}}
        @switch($public)
            @case('draft')
                <div class="card card-pad border-l-4 border-sky-500">
                    <div class="flex items-start gap-4"><span class="tone-sky tile size-12 rounded-2xl"><x-icon name="file-pen-line" class="size-6" /></span>
                        <div class="flex-1"><h3 class="text-lg font-bold text-slate-900 dark:text-white">Lengkapi pendaftaran Anda</h3>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Formulir terisi <b>{{ $a->completeness() }}%</b>. Setelah formulir dan dokumen wajib lengkap, kirim pendaftaran agar diperiksa panitia.</p>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10"><div class="h-full rounded-full bg-sky-500" style="width: {{ $a->completeness() }}%"></div></div>
                            @if ($missingFields)<p class="mt-3 text-xs text-slate-500"><b>Belum diisi:</b> {{ implode(', ', array_slice($missingFields, 0, 8)) }}{{ count($missingFields) > 8 ? ', …' : '' }}</p>@endif
                            @if ($docs['missing']->isNotEmpty())<p class="mt-1 text-xs text-slate-500"><b>Dokumen wajib belum diunggah:</b> {{ $docs['missing']->pluck('name')->implode(', ') }}</p>@endif
                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="{{ route('portal.form') }}" class="btn btn-primary"><x-icon name="file-pen-line" class="size-4" /> Isi Formulir</a>
                                <a href="{{ route('portal.documents') }}" class="btn btn-secondary"><x-icon name="upload" class="size-4" /> Unggah Dokumen</a>
                            </div></div></div>
                </div>
                @break
            @case('submitted')
                <div class="card card-pad border-l-4 border-sky-500"><div class="flex items-start gap-4"><span class="tone-sky tile size-12 rounded-2xl"><x-icon name="clock" class="size-6" /></span>
                    <div><h3 class="text-lg font-bold text-slate-900 dark:text-white">Pendaftaran sedang diperiksa</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Panitia akan memverifikasi data dan dokumen Anda. Pastikan <b>biaya pendaftaran</b> sudah dibayar dan bukti transfer diunggah agar verifikasi dapat dilanjutkan.</p>
                        <a href="{{ route('portal.payments') }}" class="btn btn-primary mt-4"><x-icon name="wallet" class="size-4" /> Lihat Pembayaran</a></div></div></div>
                @break
            @case('revision')
                <div class="card card-pad border-l-4 border-amber-500"><div class="flex items-start gap-4"><span class="tone-amber tile size-12 rounded-2xl"><x-icon name="pencil" class="size-6" /></span>
                    <div><h3 class="text-lg font-bold text-slate-900 dark:text-white">Pendaftaran perlu diperbaiki</h3>
                        <p class="mt-2 rounded-xl bg-amber-50 p-3 text-sm text-amber-900 dark:bg-amber-500/10 dark:text-amber-200"><b>Catatan panitia:</b> {{ $a->verification_note }}</p>
                        @foreach ($a->documents->where('status', 'invalid') as $d)<p class="mt-2 text-sm text-rose-600">• {{ $d->type?->name }}: {{ $d->note }}</p>@endforeach
                        <div class="mt-4 flex flex-wrap gap-2"><a href="{{ route('portal.form') }}" class="btn btn-primary">Perbaiki Formulir</a><a href="{{ route('portal.documents') }}" class="btn btn-secondary">Unggah Ulang Dokumen</a></div></div></div></div>
                @break
            @case('verified')
                <div class="card card-pad border-l-4 border-indigo-500"><div class="flex items-start gap-4"><span class="tone-indigo tile size-12 rounded-2xl"><x-icon name="check-check" class="size-6" /></span>
                    <div><h3 class="text-lg font-bold text-slate-900 dark:text-white">Berkas Anda terverifikasi ✔</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Anda lolos seleksi administrasi dan masuk tahap seleksi. Hasil akan diumumkan pada <b>{{ $a->batch?->announcement_date ? tgl($a->batch->announcement_date, 'd F Y') : 'jadwal yang akan diinformasikan' }}</b>.</p></div></div></div>
                @break
            @case('rejected')
                <div class="card card-pad border-l-4 border-rose-500"><div class="flex items-start gap-4"><span class="tone-rose tile size-12 rounded-2xl"><x-icon name="ban" class="size-6" /></span>
                    <div><h3 class="text-lg font-bold text-slate-900 dark:text-white">Pendaftaran tidak dapat dilanjutkan</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $a->verification_note }}</p></div></div></div>
                @break
            @case('accepted')
                <div class="card relative overflow-hidden border-l-4 border-emerald-500 card-pad">
                    <div class="pointer-events-none absolute -top-10 -right-10 size-48 rounded-full bg-emerald-400/20 blur-3xl"></div>
                    <div class="relative flex items-start gap-4"><span class="tone-emerald tile tile-solid size-14 rounded-2xl"><x-icon name="party-popper" class="size-7" /></span>
                        <div><h3 class="text-xl font-extrabold text-emerald-700 dark:text-emerald-300">Selamat! Anda DITERIMA 🎉</h3>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Anda diterima di <b>{{ $a->major?->name }}</b> melalui <b>{{ $a->track?->name }}</b>@if ($a->rank) (peringkat {{ $a->rank }})@endif. Lakukan <b>daftar ulang</b> sebelum {{ $a->batch?->reregistration_end ? tgl($a->batch->reregistration_end, 'd F Y') : 'batas waktu yang ditentukan' }}.</p>
                            <ol class="mt-3 list-decimal space-y-1 pl-5 text-sm text-slate-600 dark:text-slate-300">
                                <li>Bayar biaya daftar ulang{{ $reregInvoice ? ' ('.rupiah($reregInvoice->amount).')' : '' }} dan unggah bukti transfer.</li>
                                <li>Setelah dibayar & diverifikasi, datang ke sekolah membawa berkas asli untuk diproses menjadi siswa.</li>
                            </ol>
                            <div class="mt-4 flex flex-wrap gap-2"><a href="{{ route('portal.payments') }}" class="btn btn-primary"><x-icon name="wallet" class="size-4" /> Bayar Daftar Ulang</a><a href="{{ route('portal.print.letter') }}" target="_blank" class="btn btn-secondary"><x-icon name="printer" class="size-4" /> Cetak Surat Penerimaan</a></div></div></div>
                </div>
                @break
            @case('waitlist')
                <div class="card card-pad border-l-4 border-orange-500"><div class="flex items-start gap-4"><span class="tone-orange tile size-12 rounded-2xl"><x-icon name="clock" class="size-6" /></span>
                    <div><h3 class="text-lg font-bold text-slate-900 dark:text-white">Anda masuk daftar cadangan</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Kuota saat ini penuh. Bila ada calon siswa yang mengundurkan diri, panitia akan menghubungi Anda. Pantau terus portal ini.</p></div></div></div>
                @break
            @case('declined')
                <div class="card card-pad border-l-4 border-slate-400"><div class="flex items-start gap-4"><span class="tone-slate tile size-12 rounded-2xl"><x-icon name="circle-x" class="size-6" /></span>
                    <div><h3 class="text-lg font-bold text-slate-900 dark:text-white">Mohon maaf, Anda belum diterima</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Terima kasih telah mendaftar. Jangan berkecil hati — tetap semangat dan jangan berhenti belajar. Informasi lebih lanjut dapat ditanyakan ke panitia.</p></div></div></div>
                @break
            @case('enrolled')
                <div class="card card-pad border-l-4 border-teal-500"><div class="flex items-start gap-4"><span class="tone-teal tile tile-solid size-14 rounded-2xl"><x-icon name="graduation-cap" class="size-7" /></span>
                    <div><h3 class="text-xl font-extrabold text-teal-700 dark:text-teal-300">Selamat bergabung! 🎓</h3>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Daftar ulang selesai. NIS Anda <b class="font-mono text-base">{{ $a->student?->nis }}</b>@if ($a->student?->classroom) · Kelas <b>{{ $a->student->classroom->name }}</b>@endif.</p></div></div></div>
                @break
            @case('withdrawn')
                <div class="card card-pad border-l-4 border-slate-400"><h3 class="text-lg font-bold text-slate-900 dark:text-white">Pendaftaran diundurkan</h3><p class="mt-1 text-sm text-slate-500">Anda telah mengundurkan diri dari proses PPDB.</p></div>
                @break
        @endswitch

        {{-- Informasi ringkas --}}
        <div class="card card-pad">
            <h3 class="card-title mb-4">Ringkasan Pendaftaran</h3>
            <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([['Nama Lengkap', $a->full_name], ['Jalur', $a->track?->name], ['Jurusan Pilihan 1', $a->major?->name], ['Jurusan Pilihan 2', $a->major2?->name], ['Asal Sekolah', $a->school_origin], ['Rata-rata Rapor', $a->avg_score]] as [$l, $v])
                    <div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">{{ $l }}</dt><dd class="mt-0.5 text-sm font-medium text-slate-800 dark:text-slate-100">{{ $v ?: '—' }}</dd></div>
                @endforeach
            </dl>
        </div>

        @if ($payments->isNotEmpty())
        <div class="card">
            <div class="flex items-center justify-between p-5 pb-3"><h3 class="card-title">Tagihan</h3><a href="{{ route('portal.payments') }}" class="text-sm font-semibold text-emerald-600 hover:underline">Kelola pembayaran</a></div>
            <div class="divide-y divide-slate-100 dark:divide-white/[0.06]">
                @foreach ($payments as $p)
                    <div class="flex items-center justify-between gap-3 px-5 py-3"><div><p class="text-sm font-medium text-slate-800 dark:text-slate-100">{{ $p->type?->name }}</p><p class="font-mono text-xs text-slate-500">{{ $p->invoice_no }}</p></div>
                        <div class="text-right"><p class="text-sm font-bold">{{ rupiah($p->amount) }}</p><x-badge :tone="$p->statusTone()" dot>{{ $p->statusLabel() }}</x-badge></div></div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="space-y-6">
        <div class="card card-pad">
            <h3 class="card-title mb-4">Riwayat Pendaftaran</h3>
            <ol class="relative space-y-4 border-l border-slate-200 pl-5 dark:border-white/10">
                @forelse ($history as $h)
                    <li class="relative"><span class="absolute -left-[1.62rem] top-1.5 size-2.5 rounded-full bg-emerald-500 ring-4 ring-white dark:ring-[#0e1816]"></span>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $h->title }}</p>@if ($h->note)<p class="text-xs text-slate-500">{{ $h->note }}</p>@endif
                        <p class="text-[11px] text-slate-400">{{ $h->created_at->translatedFormat('d M Y H:i') }}</p></li>
                @empty<li class="text-sm text-slate-500">Belum ada aktivitas.</li>@endforelse
            </ol>
        </div>
        <div class="card card-pad">
            <h3 class="card-title mb-3">Butuh bantuan?</h3>
            <p class="text-sm text-slate-500">Hubungi panitia PPDB pada jam kerja.</p>
            <a href="{{ wa_link(setting('school_whatsapp'), 'Halo panitia PPDB, saya '.$a->full_name.' ('.($a->registration_no ?: 'belum terdaftar').') ingin bertanya.') }}" target="_blank" class="btn btn-secondary mt-3 w-full"><x-icon name="phone" class="size-4" /> Chat WhatsApp Panitia</a>
        </div>
        @if (! in_array($a->status, ['enrolled', 'withdrawn']))
        <details class="card card-pad text-sm">
            <summary class="cursor-pointer font-semibold text-slate-600 dark:text-slate-300">Mengundurkan diri dari PPDB</summary>
            <form method="POST" action="{{ route('portal.withdraw') }}" class="mt-3 space-y-2" data-confirm="Yakin mengundurkan diri? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Mengundurkan Diri" data-confirm-button="Ya, mundur">@csrf
                <textarea name="reason" rows="2" class="input" placeholder="Alasan (opsional)"></textarea><button class="btn btn-danger btn-sm w-full">Ajukan Pengunduran Diri</button></form>
        </details>
        @endif
    </div>
</div>
@endsection
