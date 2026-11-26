@extends('layouts.app')
@section('title', $p->invoice_no)

@section('content')
<x-page-header :title="'Tagihan '.$p->invoice_no" :subtitle="$p->type?->name" :back="route('payments.index')">
    <x-slot:actions>
        <x-badge :tone="$p->statusTone()" dot class="!px-3 !py-1.5 !text-sm">{{ $p->statusLabel() }}</x-badge>
        @if ($p->status === 'paid')<a href="{{ route('payments.receipt', $p->id) }}" target="_blank" class="btn btn-secondary"><x-icon name="printer" class="size-4" /> Cetak Kuitansi</a>@endif
    </x-slot:actions>
</x-page-header>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card card-pad">
            <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Tagihan</p>
            <p class="mt-1 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ rupiah($p->amount) }}</p>
            <p class="mt-1 text-sm text-slate-500 italic">{{ ucfirst(terbilang($p->amount)) }} rupiah</p>
            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Pembayar</dt><dd class="mt-0.5 text-sm font-medium text-slate-800 dark:text-slate-100">
                    {{ $p->payerName() }}
                    @if ($p->applicant)<a href="{{ route('applicants.show', $p->applicant_id) }}" class="block text-xs text-emerald-600 hover:underline">{{ $p->applicant->registration_no }} · buka data pendaftar</a>@endif
                    @if ($p->student)<a href="{{ route('students.show', $p->student_id) }}" class="block text-xs text-emerald-600 hover:underline">NIS {{ $p->student->nis }} · {{ $p->student->classroom?->name }}</a>@endif</dd></div>
                <div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Keterangan</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">{{ $p->description ?: '—' }}</dd></div>
                <div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Jatuh Tempo</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">{{ $p->due_date ? tgl($p->due_date, 'd F Y') : '—' }}</dd></div>
                <div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Dibuat</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">{{ tgl($p->created_at, 'd M Y H:i') }} oleh {{ $p->creator?->name ?? 'Sistem' }}</dd></div>
                @if ($p->method)<div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Metode</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">{{ \App\Models\Payment::METHODS[$p->method] ?? $p->method }} @if ($p->bank)· {{ $p->bank->bank_name }}@endif</dd></div>@endif
                @if ($p->sender_name)<div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Nama Pengirim</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">{{ $p->sender_name }}</dd></div>@endif
                @if ($p->paid_at)<div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Tanggal Bayar</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">{{ tgl($p->paid_at, 'd F Y H:i') }}</dd></div>@endif
                @if ($p->receipt_no)<div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">No. Kuitansi</dt><dd class="mt-0.5 font-mono text-sm font-semibold text-emerald-700 dark:text-emerald-400">{{ $p->receipt_no }}</dd></div>@endif
                @if ($p->verifier)<div><dt class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Diverifikasi</dt><dd class="mt-0.5 text-sm text-slate-800 dark:text-slate-100">{{ $p->verifier->name }} · {{ tgl($p->verified_at, 'd M Y H:i') }}</dd></div>@endif
            </dl>
            @if ($p->note && $p->status === 'rejected')<div class="mt-5 rounded-xl bg-rose-50 p-4 text-sm text-rose-700 ring-1 ring-rose-200 dark:bg-rose-500/10 dark:text-rose-300"><b>Alasan penolakan:</b> {{ $p->note }}</div>@endif
        </div>

        @if ($p->proof)
        <div class="card card-pad">
            <h3 class="card-title mb-4">Bukti Pembayaran</h3>
            @if (preg_match('/\.(jpe?g|png|webp)$/i', $p->proof))
                <a href="{{ route('payments.proof', $p->id) }}" target="_blank"><img src="{{ route('payments.proof', $p->id) }}" class="max-h-[28rem] rounded-xl ring-1 ring-slate-200 dark:ring-white/10" alt="Bukti bayar"></a>
            @else
                <a href="{{ route('payments.proof', $p->id) }}" target="_blank" class="btn btn-secondary"><x-icon name="file-text" class="size-4" /> Buka berkas bukti (PDF)</a>
            @endif
        </div>
        @endif
    </div>

    <div class="space-y-6">
        @if ($canVerify && $p->status === 'pending')
        <div class="card card-pad border-l-4 border-sky-500" x-data="{ reject: false }">
            <h3 class="card-title mb-1">Verifikasi Pembayaran</h3>
            <p class="mb-4 text-xs text-slate-500">Cocokkan nominal & pengirim pada bukti dengan mutasi rekening sekolah.</p>
            <form method="POST" action="{{ route('payments.verify', $p->id) }}" data-confirm="Sahkan pembayaran {{ $p->invoice_no }} sebesar {{ rupiah($p->amount) }}?" data-confirm-title="Sahkan Pembayaran" data-confirm-button="Ya, sahkan" data-confirm-tone="primary">@csrf
                <button class="btn btn-success w-full"><x-icon name="check-check" class="size-4" /> Sahkan / Lunas</button></form>
            <button type="button" class="btn btn-secondary mt-2 w-full" x-show="!reject" @click="reject = true"><x-icon name="x" class="size-4" /> Tolak Bukti</button>
            <form method="POST" action="{{ route('payments.reject', $p->id) }}" x-show="reject" x-cloak class="mt-2 space-y-2">@csrf
                <textarea name="reason" rows="2" required class="input" placeholder="Alasan penolakan (mis. nominal tidak sesuai)"></textarea>
                <button class="btn btn-danger w-full">Tolak & Beri Tahu</button></form>
        </div>
        @endif

        @if ($canVerify && in_array($p->status, ['unpaid', 'rejected']))
        <div class="card card-pad">
            <h3 class="card-title mb-1">Catat Pembayaran Tunai</h3>
            <p class="mb-3 text-xs text-slate-500">Untuk pembayaran langsung di loket sekolah. Langsung lunas dan kuitansi diterbitkan.</p>
            <form method="POST" action="{{ route('payments.cash', $p->id) }}" class="space-y-2" data-confirm="Catat {{ rupiah($p->amount) }} sebagai pembayaran tunai lunas?" data-confirm-title="Pembayaran Tunai" data-confirm-button="Ya, catat" data-confirm-tone="primary">@csrf
                <input name="sender_name" class="input" placeholder="Nama penyetor (opsional)" value="{{ $p->payerName() }}">
                <button class="btn btn-primary w-full"><x-icon name="wallet" class="size-4" /> Catat Tunai</button></form>
        </div>
        @endif

        @if ($canManage && ! in_array($p->status, ['paid', 'cancelled']))
        <form method="POST" action="{{ route('payments.cancel', $p->id) }}" data-confirm="Batalkan tagihan {{ $p->invoice_no }}?" data-confirm-title="Batalkan Tagihan" data-confirm-button="Ya, batalkan">@csrf
            <button class="btn btn-secondary w-full text-rose-600"><x-icon name="ban" class="size-4" /> Batalkan Tagihan</button></form>
        @endif

        @if ($banks->isNotEmpty())
        <div class="card card-pad"><h3 class="card-title mb-3">Rekening Sekolah</h3>
            <div class="space-y-3">@foreach ($banks as $b)<div class="rounded-xl bg-slate-50 p-3 dark:bg-white/5"><p class="text-xs font-semibold text-slate-500">{{ $b->bank_name }}</p><p class="font-mono text-base font-bold text-slate-900 dark:text-white">{{ $b->account_number }}</p><p class="text-xs text-slate-500">a.n. {{ $b->account_holder }}</p></div>@endforeach</div></div>
        @endif
    </div>
</div>
@endsection
