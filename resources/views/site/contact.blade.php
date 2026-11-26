@extends('layouts.site')
@section('title', 'Kontak')
@section('meta_description', 'Alamat, telepon, email, dan peta lokasi '.setting('school_name').'.')

@section('content')
@include('site._hero', ['title' => 'Hubungi Kami', 'subtitle' => 'Kami siap membantu pertanyaan Anda seputar sekolah dan PPDB.'])
<div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-5 lg:px-8">
    <div class="space-y-4 lg:col-span-2">
        @foreach ([['map-pin', 'Alamat', setting('school_address')], ['phone', 'Telepon', setting('school_phone')], ['mail', 'Email', setting('school_email')], ['clock', 'Jam Layanan', 'Senin – Jumat, 07.00 – 15.00 WIB']] as [$ic, $l, $v])
            <div class="card flex gap-4 p-5"><span class="tone-emerald tile tile-solid size-12 shrink-0 rounded-2xl"><x-icon :name="$ic" class="size-6" /></span><div><p class="text-xs font-bold tracking-wider text-slate-500 uppercase">{{ $l }}</p><p class="mt-0.5 font-semibold text-slate-900 dark:text-white">{{ $v }}</p></div></div>
        @endforeach
        <div class="flex flex-wrap gap-3"><a href="{{ wa_link(setting('school_whatsapp'), 'Halo, saya ingin bertanya.') }}" target="_blank" rel="noopener" class="btn btn-primary"><x-icon name="phone" class="size-4" /> WhatsApp</a><a href="{{ route('complaint.form') }}" class="btn btn-secondary"><x-icon name="message-square-warning" class="size-4" /> Kirim Pengaduan</a></div>
    </div>
    <div class="card overflow-hidden lg:col-span-3">
        @if (setting('map_embed') && preg_match('#^https://(www\.)?google\.[a-z.]+/maps/embed#i', setting('map_embed')))
            <iframe src="{{ setting('map_embed') }}" class="h-full min-h-[24rem] w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi sekolah"></iframe>
        @else
            <div class="flex h-full min-h-[24rem] flex-col items-center justify-center bg-gradient-to-br from-emerald-50 to-teal-50 p-8 text-center dark:from-emerald-500/10 dark:to-teal-500/5">
                <span class="tone-emerald tile tile-solid size-16 rounded-2xl"><x-icon name="map-pin" class="size-8" /></span>
                <p class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ setting('school_name') }}</p><p class="mt-1 max-w-sm text-slate-500">{{ setting('school_address') }}</p>
                <a href="https://www.google.com/maps/search/{{ urlencode(setting('school_name').' '.setting('school_address')) }}" target="_blank" rel="noopener" class="btn btn-secondary mt-5">Buka di Google Maps</a>
            </div>
        @endif
    </div>
</div>
@endsection
