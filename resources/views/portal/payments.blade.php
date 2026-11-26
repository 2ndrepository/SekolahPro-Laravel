@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
<div x-data="{ modal: {{ $errors->hasAny(['proof', 'bank_account_id', 'sender_name', 'paid_at']) ? 'true' : 'false' }}, pid: {{ (int) old('_pid', 0) }}, label: '' }">
<x-page-header title="Pembayaran" subtitle="Pembayaran dilakukan dengan transfer bank manual. Unggah bukti transfer agar diverifikasi bendahara." />

@if ($banks->isNotEmpty())
<div class="card card-pad mb-6">
    <h3 class="card-title mb-3">Rekening Tujuan Transfer</h3>
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($banks as $b)
            <div class="rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 p-4 ring-1 ring-emerald-100 dark:from-emerald-500/10 dark:to-teal-500/5 dark:ring-emerald-500/20">
                <p class="text-xs font-semibold tracking-wider text-emerald-700 uppercase dark:text-emerald-300">{{ $b->bank_name }}</p>
                <div class="mt-1 flex items-center justify-between gap-2"><p class="font-mono text-xl font-extrabold text-slate-900 dark:text-white">{{ $b->account_number }}</p>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="copyText('{{ preg_replace('/\D/', '', $b->account_number) }}', this)">Salin</button></div>
                <p class="text-sm text-slate-600 dark:text-slate-300">a.n. {{ $b->account_holder }}</p>
            </div>
        @endforeach
    </div>
    <p class="hint mt-3">Transfer sesuai <b>nominal tagihan</b> (tanpa pembulatan), lalu unggah bukti transfer pada tagihan di bawah.</p>
</div>
@endif

<div class="space-y-4">
@forelse ($payments as $p)
    <div class="card card-pad animate-fade-up">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-4">
                <span class="tone-{{ $p->statusTone() }} tile size-12 rounded-2xl"><x-icon name="wallet" class="size-6" /></span>
                <div><p class="text-base font-bold text-slate-900 dark:text-white">{{ $p->type?->name }}</p>
                    <p class="font-mono text-xs text-slate-500">{{ $p->invoice_no }} @if ($p->due_date)· jatuh tempo {{ tgl($p->due_date) }}@endif</p>
                    <div class="mt-2"><x-badge :tone="$p->statusTone()" dot>{{ $p->statusLabel() }}</x-badge></div></div>
            </div>
            <div class="text-left sm:text-right"><p class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ rupiah($p->amount) }}</p>
                @if ($p->receipt_no)<p class="font-mono text-xs text-emerald-600">Kuitansi {{ $p->receipt_no }}</p>@endif</div>
        </div>
        @if ($p->status === 'rejected')<p class="mt-4 rounded-xl bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-500/10 dark:text-rose-300"><b>Bukti ditolak:</b> {{ $p->note }}</p>@endif
        @if ($p->status === 'pending')<p class="mt-4 rounded-xl bg-sky-50 p-3 text-sm text-sky-800 dark:bg-sky-500/10 dark:text-sky-200">Bukti transfer sudah dikirim ({{ tgl($p->paid_at, 'd M Y') }}). Menunggu verifikasi bendahara.
            <a href="{{ route('portal.payments.proof.view', $p->id) }}" target="_blank" class="font-semibold underline">Lihat bukti</a></p>@endif
        <div class="mt-4 flex flex-wrap gap-2">
            @if (in_array($p->status, ['unpaid', 'rejected']))
                <button type="button" class="btn btn-primary" @click="pid = {{ $p->id }}; label = '{{ $p->type?->name }} — {{ rupiah($p->amount) }}'; modal = true"><x-icon name="upload" class="size-4" /> Unggah Bukti Transfer</button>
            @endif
            @if ($p->status === 'paid')<a href="{{ route('portal.payments.receipt', $p->id) }}" target="_blank" class="btn btn-secondary"><x-icon name="printer" class="size-4" /> Cetak Kuitansi</a>@endif
        </div>
    </div>
@empty
    <div class="card"><x-empty icon="wallet" title="Belum ada tagihan" text="Tagihan biaya pendaftaran muncul otomatis setelah Anda mengirim pendaftaran (jika ada biaya). Tagihan daftar ulang muncul setelah pengumuman bila Anda diterima." /></div>
@endforelse
</div>

<x-modal show="modal" width="max-w-lg" title="Unggah Bukti Transfer">
    <form method="POST" :action="'{{ url('/pendaftar/pembayaran') }}/' + pid + '/bukti'" enctype="multipart/form-data" class="space-y-4">@csrf
        <input type="hidden" name="_pid" :value="pid">
        <p class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-200" x-text="label"></p>
        <div><label class="label">Rekening tujuan <span class="text-rose-500">*</span></label>
            <select name="bank_account_id" class="input" required><option value="">— Pilih rekening yang Anda transfer —</option>@foreach ($banks as $b)<option value="{{ $b->id }}" @selected(old('bank_account_id') == $b->id)>{{ $b->bank_name }} — {{ $b->account_number }}</option>@endforeach</select>@error('bank_account_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="label">Nama pengirim <span class="text-rose-500">*</span></label><input name="sender_name" class="input" required value="{{ old('sender_name', $a->full_name) }}">@error('sender_name')<p class="error-text">{{ $message }}</p>@enderror</div>
            <div><label class="label">Tanggal transfer <span class="text-rose-500">*</span></label><input type="date" name="paid_at" class="input" required max="{{ date('Y-m-d') }}" value="{{ old('paid_at', date('Y-m-d')) }}">@error('paid_at')<p class="error-text">{{ $message }}</p>@enderror</div>
        </div>
        <div><label class="label">Bukti transfer (JPG/PNG/PDF, maks 3 MB) <span class="text-rose-500">*</span></label>
            <input type="file" name="proof" required accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">@error('proof')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-secondary" @click="modal = false">Batal</button><button class="btn btn-primary"><x-icon name="send" class="size-4" /> Kirim Bukti</button></div>
    </form>
</x-modal>
</div>
@endsection
