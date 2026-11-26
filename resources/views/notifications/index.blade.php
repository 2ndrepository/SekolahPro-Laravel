@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<x-page-header title="Notifikasi" :subtitle="$unread > 0 ? $unread.' notifikasi belum dibaca' : 'Semua notifikasi sudah dibaca'">
    <x-slot:actions>
        <a href="{{ route('notifications.index') }}" class="btn {{ ! $filter ? 'btn-primary' : 'btn-secondary' }}">Semua</a>
        <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="btn {{ $filter === 'unread' ? 'btn-primary' : 'btn-secondary' }}">Belum dibaca</a>
        @if ($unread > 0)<form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="btn btn-secondary"><x-icon name="check-check" class="size-4" /> Tandai semua dibaca</button></form>@endif
    </x-slot:actions>
</x-page-header>

<div class="card divide-y divide-slate-100 dark:divide-white/[0.06]">
    @forelse ($items as $n)
        <div class="flex items-start gap-4 p-4 {{ $n->isUnread() ? 'bg-emerald-50/50 dark:bg-emerald-500/5' : '' }}">
            <span class="tone-{{ $n->tone }} tile mt-0.5 size-11 rounded-xl"><x-icon :name="$n->icon" class="size-5" /></span>
            <a href="{{ route('notifications.open', $n->id) }}" class="min-w-0 flex-1">
                <p class="{{ $n->isUnread() ? 'font-bold text-slate-900 dark:text-white' : 'font-medium text-slate-700 dark:text-slate-300' }}">{{ $n->title }} @if ($n->isUnread())<span class="ml-1 inline-block size-2 rounded-full bg-emerald-500 align-middle"></span>@endif</p>
                @if ($n->body)<p class="mt-0.5 text-sm text-slate-500">{{ $n->body }}</p>@endif
                <p class="mt-1 text-xs text-slate-400">{{ $n->created_at->translatedFormat('d F Y, H:i') }} · {{ $n->created_at->diffForHumans() }}</p>
            </a>
            <form method="POST" action="{{ route('notifications.destroy', $n->id) }}">@csrf @method('DELETE')<button class="btn-icon hover:!text-rose-600" title="Hapus"><x-icon name="trash-2" class="size-4" /></button></form>
        </div>
    @empty
        <x-empty icon="bell" title="Tidak ada notifikasi" text="Pemberitahuan penting akan muncul di sini." />
    @endforelse
    {{ $items->links() }}
</div>
@endsection
