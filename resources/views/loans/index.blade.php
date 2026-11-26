@extends('layouts.app')
@section('title', 'Peminjaman Buku')

@section('content')
<div x-data="{ modal: {{ $errors->any() && old('borrower_type') ? 'true' : 'false' }}, type: '{{ old('borrower_type', 'student') }}' }">
<x-page-header title="Peminjaman Buku" :subtitle="'Batas pinjam '.setting('library_max_items').' buku, '.setting('library_loan_days').' hari, denda '.rupiah(setting('library_fine_per_day')).'/hari.'">
    <x-slot:actions>
        <a href="{{ route('books.index') }}" class="btn btn-secondary"><x-icon name="library" class="size-4" /> Koleksi Buku</a>
        @if ($canManage)<button type="button" class="btn btn-primary" @click="modal = true"><x-icon name="plus" class="size-4" /> Catat Peminjaman</button>@endif
    </x-slot:actions>
</x-page-header>

<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <x-stat label="Sedang Dipinjam" :value="$stats['active']" icon="repeat" tone="sky" :href="route('loans.index', ['status' => 'borrowed'])" />
    <x-stat label="Terlambat" :value="$stats['overdue']" icon="triangle-alert" tone="rose" :href="route('loans.index', ['status' => 'overdue'])" />
    <x-stat label="Pinjaman Bulan Ini" :value="$stats['month']" icon="calendar-days" tone="emerald" />
    <x-stat label="Denda Belum Dibayar" :value="rupiah($stats['fines'])" icon="wallet" tone="amber" :href="route('loans.index', ['fine' => 1])" />
</div>

<div class="card">
    <form method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center dark:border-white/[0.06]">
        <div class="relative flex-1"><x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" /><input name="q" value="{{ $q }}" placeholder="Cari no. pinjam, judul buku, peminjam…" class="input pl-10"></div>
        <select name="status" class="input sm:w-48" onchange="this.form.submit()"><option value="">Semua Status</option>@foreach (['borrowed' => 'Dipinjam', 'overdue' => 'Terlambat', 'returned' => 'Dikembalikan', 'lost' => 'Hilang'] as $k => $l)<option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>@endforeach</select>
        <button class="btn btn-secondary">Cari</button>@if ($q || $status || request('fine'))<a href="{{ route('loans.index') }}" class="btn btn-ghost">Reset</a>@endif
    </form>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Peminjaman</th><th>Peminjam</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th class="num">Denda</th>@if ($canManage)<th class="text-right">Aksi</th>@endif</tr></thead>
            <tbody>
            @forelse ($items as $l)
                @php $fine = $l->status === 'borrowed' ? $l->currentFine() : (float) $l->fine; @endphp
                <tr>
                    <td><p class="font-semibold text-slate-900 dark:text-white">{{ $l->book?->title }}</p><p class="font-mono text-xs text-slate-500">{{ $l->loan_no }}@if ($l->renew_count) · diperpanjang {{ $l->renew_count }}×@endif</p></td>
                    <td><p class="text-slate-800 dark:text-slate-100">{{ $l->borrowerName() }}</p><p class="text-xs text-slate-500">{{ $l->borrower_type === 'teacher' ? 'Guru / Staf' : 'NIS '.$l->student?->nis }}</p></td>
                    <td class="whitespace-nowrap text-slate-500">{{ tgl($l->loan_date) }}</td>
                    <td class="whitespace-nowrap {{ $l->isOverdue() ? 'font-semibold text-rose-600' : 'text-slate-500' }}">{{ tgl($l->due_date) }}@if ($l->returned_at)<p class="text-xs font-normal text-emerald-600">kembali {{ tgl($l->returned_at) }}</p>@endif</td>
                    <td><x-badge :tone="$l->statusTone()" dot>{{ $l->statusLabel() }}</x-badge></td>
                    <td class="num">@if ($fine > 0)<span class="font-semibold {{ $l->fine_paid ? 'text-slate-400 line-through' : 'text-rose-600' }}">{{ rupiah($fine) }}</span>@if ($l->status !== 'borrowed' && ! $l->fine_paid)<p class="text-[11px] text-rose-500">belum dibayar</p>@endif @else — @endif</td>
                    @if ($canManage)
                    <td class="text-right whitespace-nowrap">
                        @if ($l->status === 'borrowed')
                            <form method="POST" action="{{ route('loans.return', $l->id) }}" class="inline" data-confirm="Catat pengembalian &quot;{{ $l->book?->title }}&quot;?{{ $fine > 0 ? ' Denda keterlambatan '.rupiah($fine).'.' : '' }}" data-confirm-title="Pengembalian Buku" data-confirm-button="Ya, kembalikan" data-confirm-tone="primary">@csrf<button class="btn btn-success btn-sm">Kembalikan</button></form>
                            @if (! $l->isOverdue() && $l->renew_count < (int) setting('library_max_renew'))<form method="POST" action="{{ route('loans.renew', $l->id) }}" class="inline">@csrf<button class="btn btn-secondary btn-sm" title="Perpanjang">Perpanjang</button></form>@endif
                            <form method="POST" action="{{ route('loans.lost', $l->id) }}" class="inline" data-confirm="Tandai buku ini hilang? Stok total buku akan dikurangi." data-confirm-title="Buku Hilang" data-confirm-button="Ya, tandai hilang">@csrf<button class="btn-icon hover:!text-rose-600" title="Tandai hilang"><x-icon name="ban" class="size-4" /></button></form>
                        @elseif ($l->fine > 0 && ! $l->fine_paid)
                            <form method="POST" action="{{ route('loans.fine', $l->id) }}" class="inline">@csrf<button class="btn btn-secondary btn-sm">Denda lunas</button></form>
                        @else
                            <form method="POST" action="{{ route('loans.destroy', $l->id) }}" class="inline" data-confirm="Hapus riwayat peminjaman ini?" data-confirm-title="Hapus Riwayat" data-confirm-button="Ya, hapus">@csrf @method('DELETE')<button class="btn-icon hover:!text-rose-600"><x-icon name="trash-2" class="size-4" /></button></form>
                        @endif
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="7"><x-empty icon="repeat" title="Belum ada peminjaman" text="Catat peminjaman pertama menggunakan tombol di atas." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>

@if ($canManage)
<x-modal show="modal" width="max-w-lg" title="Catat Peminjaman Buku">
    <form method="POST" action="{{ route('loans.store') }}" class="space-y-4">@csrf
        <div class="grid grid-cols-2 gap-2">
            @foreach (['student' => 'Siswa', 'teacher' => 'Guru / Staf'] as $k => $l)<label class="flex cursor-pointer items-center justify-center rounded-xl p-3 text-sm font-semibold ring-1 ring-slate-200 dark:ring-white/10" :class="type === '{{ $k }}' ? 'bg-emerald-50 !ring-2 !ring-emerald-500 text-emerald-700 dark:bg-emerald-500/10' : ''"><input type="radio" name="borrower_type" value="{{ $k }}" x-model="type" class="sr-only">{{ $l }}</label>@endforeach
        </div>
        <div x-show="type === 'student'"><label class="label">Siswa</label><select name="student_id" class="input"><option value="">— Pilih siswa —</option>@foreach ($students as $s)<option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->name }} ({{ $s->nis }})</option>@endforeach</select>@error('student_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div x-show="type === 'teacher'" x-cloak><label class="label">Guru / Staf</label><select name="teacher_id" class="input"><option value="">— Pilih guru —</option>@foreach ($teachers as $t)<option value="{{ $t->id }}" @selected(old('teacher_id') == $t->id)>{{ $t->name }}</option>@endforeach</select>@error('teacher_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div><label class="label">Buku (hanya yang tersedia)</label><select name="book_id" class="input"><option value="">— Pilih buku —</option>@foreach ($books as $b)<option value="{{ $b->id }}" @selected(old('book_id') == $b->id)>{{ $b->title }} — {{ $b->author }} ({{ $b->available }} tersedia)</option>@endforeach</select>@error('book_id')<p class="error-text">{{ $message }}</p>@enderror</div>
        <div class="grid gap-4 sm:grid-cols-2"><div><label class="label">Tanggal Pinjam</label><input type="date" name="loan_date" class="input" max="{{ date('Y-m-d') }}" value="{{ old('loan_date', date('Y-m-d')) }}"></div>
            <div><label class="label">Catatan</label><input name="notes" class="input" value="{{ old('notes') }}"></div></div>
        <p class="hint">Jatuh tempo otomatis {{ setting('library_loan_days') }} hari setelah tanggal pinjam.</p>
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-secondary" @click="modal = false">Batal</button><button class="btn btn-primary">Simpan Peminjaman</button></div>
    </form>
</x-modal>
@endif
</div>
@endsection
