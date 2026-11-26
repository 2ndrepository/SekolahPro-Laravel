@php
    $is = fn (string ...$p) => request()->routeIs(...$p);
    $links = [
        ['Beranda', 'layout-dashboard', route('portal.home'), $is('portal.home')],
        ['Formulir Pendaftaran', 'file-pen-line', route('portal.form'), $is('portal.form*')],
        ['Unggah Dokumen', 'upload', route('portal.documents'), $is('portal.documents*')],
        ['Pembayaran', 'wallet', route('portal.payments'), $is('portal.payments*')],
        ['Cetak Bukti & Kartu', 'printer', route('portal.print'), $is('portal.print*')],
        ['Notifikasi', 'bell', route('notifications.index'), $is('notifications.*')],
    ];
@endphp
<p class="nav-heading">Portal Pendaftar</p>
<div class="space-y-0.5">
    @foreach ($links as $l)
        <a href="{{ $l[2] }}" class="nav-link {{ $l[3] ? 'active' : '' }}" @click="sidebar = false">
            <x-icon :name="$l[1]" class="size-[18px] shrink-0 {{ $l[3] ? 'text-emerald-300' : '' }}" />
            <span class="flex-1 truncate">{{ $l[0] }}</span>
        </a>
    @endforeach
</div>
<p class="nav-heading">Bantuan</p>
<div class="space-y-0.5">
    <a href="{{ route('ppdb.info') }}" target="_blank" class="nav-link"><x-icon name="info" class="size-[18px]" /><span class="flex-1">Informasi PPDB</span></a>
    <a href="{{ route('complaint.form') }}" target="_blank" class="nav-link"><x-icon name="message-square-warning" class="size-[18px]" /><span class="flex-1">Pengaduan</span></a>
    <a href="{{ wa_link(setting('school_whatsapp'), 'Halo panitia PPDB, saya ingin bertanya.') }}" target="_blank" class="nav-link"><x-icon name="phone" class="size-[18px]" /><span class="flex-1">Hubungi Panitia</span></a>
</div>
