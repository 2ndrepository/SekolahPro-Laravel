@extends('layouts.app')
@section('title', $item->name)

@section('content')
<div x-data="{ modal: false, editId: null, form: { user_id: '', name: '', position: 'Anggota', phone: '', duties: '' }, rows: @js($members->mapWithKeys(fn ($m) => [$m->id => ['user_id' => (string) $m->user_id, 'name' => $m->name, 'position' => $m->position, 'phone' => (string) $m->phone, 'duties' => (string) $m->duties]])),
    add() { this.editId = null; this.form = { user_id: '', name: '', position: 'Anggota', phone: '', duties: '' }; this.modal = true; },
    edit(id) { this.editId = id; this.form = { ...this.rows[id] }; this.modal = true; },
    get action() { return this.editId ? '{{ url('/admin/ppdb/panitia/'.$item->id.'/anggota') }}/' + this.editId : '{{ route('committees.members.add', $item->id) }}'; } }">
<x-page-header :title="$item->name" :subtitle="'TA '.$item->year?->name.($item->sk_number ? ' · SK '.$item->sk_number : '').($item->sk_date ? ' · '.tgl($item->sk_date) : '')" :back="route('committees.index')">
    <x-slot:actions>
        @if ($canManage)<button type="button" class="btn btn-primary" @click="add()"><x-icon name="user-plus" class="size-4" /> Tambah Anggota</button>@endif
    </x-slot:actions>
</x-page-header>

@if ($item->description)<div class="card card-pad mb-6 text-sm text-slate-600 dark:text-slate-300">{{ $item->description }}</div>@endif

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @forelse ($members as $m)
        <div class="card card-pad animate-fade-up">
            <div class="flex items-start gap-3">
                <span class="tile tile-solid tone-{{ $m->position === 'Ketua' ? 'indigo' : ($m->position === 'Wakil Ketua' ? 'violet' : ($m->position === 'Bendahara' ? 'amber' : 'emerald')) }} size-12 rounded-full text-sm font-bold">{{ mb_strtoupper(mb_substr($m->name, 0, 1).(mb_substr(explode(' ', $m->name)[1] ?? '', 0, 1))) }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold text-slate-900 dark:text-white">{{ $m->name }}</p>
                    <x-badge tone="emerald">{{ $m->position }}</x-badge>
                    @if ($m->user)<p class="mt-1 truncate text-xs text-slate-500">Akun: {{ $m->user->email }}</p>@endif
                </div>
                @if ($canManage)
                <div class="flex">
                    <button type="button" class="btn-icon" @click="edit({{ $m->id }})"><x-icon name="pencil" class="size-4" /></button>
                    <form method="POST" action="{{ route('committees.members.remove', [$item->id, $m->id]) }}" data-confirm="Hapus {{ $m->name }} dari kepanitiaan?" data-confirm-title="Hapus Anggota" data-confirm-button="Ya, hapus">@csrf @method('DELETE')
                        <button class="btn-icon hover:!bg-rose-50 hover:!text-rose-600"><x-icon name="trash-2" class="size-4" /></button></form>
                </div>
                @endif
            </div>
            @if ($m->duties)<p class="mt-3 text-sm text-slate-600 dark:text-slate-300">{{ $m->duties }}</p>@endif
            @if ($m->phone)<a href="{{ wa_link($m->phone) }}" target="_blank" class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 hover:underline dark:text-emerald-400"><x-icon name="phone" class="size-3.5" /> {{ $m->phone }}</a>@endif
        </div>
    @empty
        <div class="card sm:col-span-2 xl:col-span-3"><x-empty icon="users" title="Belum ada anggota panitia" text="Tambahkan anggota dan tentukan jabatannya." /></div>
    @endforelse
</div>

@if ($canManage)
<x-modal show="modal" width="max-w-lg" title="Anggota Panitia">
    <form method="POST" :action="action" class="space-y-4">@csrf
        <template x-if="editId"><input type="hidden" name="_method" value="PUT"></template>
        <div><label class="label">Hubungkan dengan akun pengguna (opsional)</label>
            <select name="user_id" x-model="form.user_id" class="input"><option value="">— Bukan pengguna sistem —</option>@foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->roleLabel() }})</option>@endforeach</select></div>
        <div><label class="label">Nama</label><input name="name" x-model="form.name" class="input" placeholder="Kosongkan bila memilih akun pengguna"></div>
        <div><label class="label">Jabatan <span class="text-rose-500">*</span></label>
            <select name="position" x-model="form.position" class="input">@foreach ($positions as $p)<option>{{ $p }}</option>@endforeach</select></div>
        <div><label class="label">No. HP / WhatsApp</label><input name="phone" x-model="form.phone" class="input"></div>
        <div><label class="label">Tugas</label><textarea name="duties" x-model="form.duties" rows="2" class="input"></textarea></div>
        @if ($errors->any())<p class="error-text">{{ $errors->first() }}</p>@endif
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-secondary" @click="modal = false">Batal</button><button class="btn btn-primary">Simpan</button></div>
    </form>
</x-modal>
@endif
</div>
@endsection
