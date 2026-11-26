@extends('layouts.site')
@section('title', 'Pengaduan & Aspirasi')
@section('meta_description', 'Sampaikan pengaduan, saran, dan aspirasi kepada '.setting('school_name').'. Tiket dapat dilacak secara online.')

@section('content')
@include('site._hero', ['title' => 'Pengaduan & Aspirasi', 'subtitle' => 'Sampaikan keluhan, saran, atau laporan Anda. Setiap pengaduan mendapat nomor tiket yang dapat dilacak.'])
<div class="mx-auto grid max-w-6xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_20rem] lg:px-8">
    <form method="POST" action="{{ route('complaint.store') }}" enctype="multipart/form-data" class="card card-pad space-y-5">
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="name" label="Nama Lengkap" required />
            <x-input name="email" type="email" label="Email" required hint="Dipakai untuk melacak tiket." />
            <x-input name="phone" label="No. HP / WhatsApp (opsional)" />
            <x-select name="category" label="Kategori" required>@foreach (\App\Models\Complaint::CATEGORIES as $c)<option @selected(old('category') === $c)>{{ $c }}</option>@endforeach</x-select>
            <x-input name="subject" label="Judul Pengaduan" required span="2" />
            <x-textarea name="message" label="Uraian Pengaduan" rows="6" span="2" hint="Jelaskan kronologi, waktu, dan pihak terkait selengkap mungkin (min. 15 karakter)." />
            <div class="sm:col-span-2"><label class="label">Lampiran (opsional, JPG/PNG/PDF maks 3 MB)</label><input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">@error('attachment')<p class="error-text">{{ $message }}</p>@enderror</div>
        </div>
        <button class="btn btn-primary !px-6 !py-3"><x-icon name="send" class="size-4" /> Kirim Pengaduan</button>
    </form>
    <aside class="space-y-4">
        <div class="card p-5"><h3 class="font-bold text-slate-900 dark:text-white">Sudah mengirim?</h3><p class="mt-1 text-sm text-slate-500">Lacak status pengaduan menggunakan nomor tiket dan email Anda.</p><a href="{{ route('complaint.track') }}" class="btn btn-secondary mt-4 w-full">Lacak Tiket</a></div>
        <div class="card p-5 text-sm text-slate-600 dark:text-slate-300"><h3 class="mb-2 font-bold text-slate-900 dark:text-white">Ketentuan</h3><ul class="list-disc space-y-1 pl-5"><li>Gunakan bahasa yang sopan dan jelas.</li><li>Identitas pelapor dijaga kerahasiaannya.</li><li>Pengaduan ditindaklanjuti maksimal 3 hari kerja.</li></ul></div>
    </aside>
</div>
@endsection
