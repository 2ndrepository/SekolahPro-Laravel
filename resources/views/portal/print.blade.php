@extends('layouts.app')
@section('title', 'Cetak Bukti & Kartu')

@section('content')
@php $sent = $a->status !== 'draft'; $accepted = in_array($a->status, ['accepted', 'enrolled']) && $a->batch?->is_announced; @endphp
<x-page-header title="Cetak Bukti & Kartu" subtitle="Dokumen resmi pendaftaran Anda. Cetak pada kertas A4 atau simpan sebagai PDF melalui dialog cetak browser." />
<div class="grid gap-4 md:grid-cols-3">
    @foreach ([
        ['Bukti Pendaftaran', 'Formulir ringkas berisi data pendaftar dan nomor pendaftaran.', 'file-text', route('portal.print.form'), $sent, 'Tersedia setelah pendaftaran dikirim'],
        ['Kartu Peserta Seleksi', 'Kartu tanda peserta dengan barcode nomor pendaftaran.', 'id-card', route('portal.print.card'), $sent, 'Tersedia setelah pendaftaran dikirim'],
        ['Surat Penerimaan', 'Surat keterangan diterima sebagai peserta didik baru.', 'mail', route('portal.print.letter'), $accepted, 'Tersedia bila Anda diterima dan hasil sudah diumumkan'],
    ] as [$t, $d, $ic, $url, $ok, $why])
        <div class="card card-pad flex flex-col">
            <span class="tone-emerald tile tile-solid size-12 rounded-2xl"><x-icon :name="$ic" class="size-6" /></span>
            <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ $t }}</h3><p class="mt-1 flex-1 text-sm text-slate-500">{{ $d }}</p>
            @if ($ok)<a href="{{ $url }}" target="_blank" class="btn btn-primary mt-4"><x-icon name="printer" class="size-4" /> Buka & Cetak</a>
            @else<button disabled class="btn btn-secondary mt-4">{{ $why }}</button>@endif
        </div>
    @endforeach
</div>
@endsection
