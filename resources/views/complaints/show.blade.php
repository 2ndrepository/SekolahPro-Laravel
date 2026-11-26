@extends('layouts.app')
@section('title', $c->ticket_no)

@section('content')
<x-page-header :title="$c->subject" :subtitle="$c->ticket_no.' · '.$c->category.' · '.tgl($c->created_at, 'd F Y H:i')" :back="route('complaints.index')">
    <x-slot:actions><x-badge :tone="$c->statusTone()" dot class="!px-3 !py-1.5 !text-sm">{{ $c->statusLabel() }}</x-badge>
        <a href="{{ route('complaint.track', ['ticket' => $c->ticket_no, 'email' => $c->email]) }}" target="_blank" class="btn btn-secondary"><x-icon name="external-link" class="size-4" /> Tampilan Pelapor</a></x-slot:actions>
</x-page-header>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card card-pad">
            <div class="mb-4 flex items-center gap-3"><span class="tone-sky tile size-11 rounded-full font-bold">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</span>
                <div><p class="font-semibold text-slate-900 dark:text-white">{{ $c->name }}</p><p class="text-xs text-slate-500">{{ $c->email }}@if ($c->phone) · {{ $c->phone }}@endif</p></div>
                @if ($c->phone)<a href="{{ wa_link($c->phone, 'Halo '.$c->name.', menindaklanjuti pengaduan '.$c->ticket_no) }}" target="_blank" class="btn btn-secondary btn-sm ml-auto"><x-icon name="phone" class="size-3.5" /> WhatsApp</a>@endif</div>
            <p class="whitespace-pre-line text-slate-700 dark:text-slate-200">{{ $c->message }}</p>
            @if ($c->attachment)<a href="{{ route('complaints.attachment', $c->id) }}" target="_blank" class="btn btn-secondary btn-sm mt-4"><x-icon name="file-text" class="size-4" /> Lihat lampiran</a>@endif
        </div>

        <div class="space-y-3">
            <h3 class="card-title">Riwayat Tanggapan</h3>
            @forelse ($c->replies as $r)
                <div class="card p-5 {{ $r->is_internal ? 'border-l-4 border-amber-400 bg-amber-50/50 dark:bg-amber-500/5' : 'border-l-4 border-emerald-500' }}">
                    <div class="mb-1 flex items-center gap-2"><span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $r->user?->name ?? 'Petugas' }}</span>@if ($r->is_internal)<x-badge tone="amber">Catatan internal</x-badge>@endif<span class="ml-auto text-xs text-slate-400">{{ tgl($r->created_at, 'd M Y H:i') }}</span></div>
                    <p class="whitespace-pre-line text-sm text-slate-700 dark:text-slate-200">{{ $r->message }}</p>
                </div>
            @empty<div class="card"><x-empty icon="clock" title="Belum ada tanggapan" /></div>@endforelse
        </div>

        @if ($canManage)
        <form method="POST" action="{{ route('complaints.reply', $c->id) }}" class="card card-pad space-y-4" x-data="{ internal: false }">@csrf
            <h3 class="card-title">Tulis Tanggapan</h3>
            <textarea name="message" rows="4" required class="input" placeholder="Tanggapan untuk pelapor…">{{ old('message') }}</textarea>@error('message')<p class="error-text">{{ $message }}</p>@enderror
            <div class="flex flex-wrap items-center gap-4">
                <label class="flex cursor-pointer items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300"><input type="checkbox" name="is_internal" value="1" x-model="internal" class="check"> Catatan internal (tidak terlihat pelapor)</label>
                <select name="status" class="input !w-48" x-show="!internal"><option value="">Status: otomatis</option>@foreach (\App\Models\Complaint::STATUSES as $k => [$l])<option value="{{ $k }}">Ubah ke {{ $l }}</option>@endforeach</select>
                <button class="btn btn-primary ml-auto"><x-icon name="send" class="size-4" /> Kirim</button>
            </div>
        </form>
        @endif
    </div>

    <div class="space-y-6">
        @if ($canManage)
        <form method="POST" action="{{ route('complaints.update', $c->id) }}" class="card card-pad space-y-3">@csrf @method('PUT')
            <h3 class="card-title">Penanganan</h3>
            <div><label class="label">Status</label><select name="status" class="input">@foreach (\App\Models\Complaint::STATUSES as $k => [$l])<option value="{{ $k }}" @selected($c->status === $k)>{{ $l }}</option>@endforeach</select></div>
            <div><label class="label">Prioritas</label><select name="priority" class="input">@foreach (\App\Models\Complaint::PRIORITIES as $k => [$l])<option value="{{ $k }}" @selected($c->priority === $k)>{{ $l }}</option>@endforeach</select></div>
            <div><label class="label">Ditugaskan kepada</label><select name="assigned_to" class="input"><option value="">— Belum ditugaskan —</option>@foreach ($staff as $u)<option value="{{ $u->id }}" @selected($c->assigned_to === $u->id)>{{ $u->name }} ({{ $u->roleLabel() }})</option>@endforeach</select></div>
            <button class="btn btn-primary w-full">Simpan</button>
        </form>
        <form method="POST" action="{{ route('complaints.destroy', $c->id) }}" data-confirm="Hapus pengaduan {{ $c->ticket_no }} beserta seluruh tanggapannya?" data-confirm-title="Hapus Pengaduan" data-confirm-button="Ya, hapus">@csrf @method('DELETE')
            <button class="btn btn-secondary w-full text-rose-600"><x-icon name="trash-2" class="size-4" /> Hapus Pengaduan</button></form>
        @endif
        @if ($c->resolved_at)<div class="card card-pad text-sm text-slate-600 dark:text-slate-300"><p class="font-semibold text-slate-900 dark:text-white">Diselesaikan</p><p>{{ tgl($c->resolved_at, 'd F Y H:i') }}</p></div>@endif
    </div>
</div>
@endsection
