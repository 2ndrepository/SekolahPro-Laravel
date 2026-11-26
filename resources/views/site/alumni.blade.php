@extends('layouts.site')
@section('title', 'Alumni')
@section('meta_description', 'Jejak alumni '.setting('school_name').': kuliah, karier, dan testimoni.')

@section('content')
@include('site._hero', ['title' => 'Alumni', 'subtitle' => 'Lulusan kami melanjutkan studi dan berkarya di berbagai bidang.'])
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-wrap gap-2">
        <a href="{{ route('alumni.public') }}" class="badge tone-emerald !px-3 !py-1.5 {{ ! request('angkatan') ? 'ring-2 ring-emerald-500' : '' }}">Semua Angkatan</a>
        @foreach ($years as $y)<a href="{{ route('alumni.public', ['angkatan' => $y]) }}" class="badge tone-slate !px-3 !py-1.5 {{ request('angkatan') == $y ? 'ring-2 ring-emerald-500' : '' }}">{{ $y }}</a>@endforeach
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($items as $a)
            <div class="card p-6 transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center gap-4">
                    @if ($a->photoUrl())<img src="{{ $a->photoUrl() }}" class="size-14 rounded-full object-cover ring-2 ring-emerald-100" alt="">@else<span class="tone-emerald tile tile-solid size-14 rounded-full text-base font-bold">{{ $a->initials() }}</span>@endif
                    <div class="min-w-0"><h2 class="truncate font-bold text-slate-900 dark:text-white">{{ $a->name }}</h2><p class="text-xs text-slate-500">Angkatan {{ $a->graduation_year }}@if ($a->major) · {{ $a->major->code }}@endif</p></div>
                </div>
                <div class="mt-4 flex items-center gap-2"><x-badge :tone="\App\Models\Alumnus::ACTIVITIES[$a->activity_type][1]">{{ \App\Models\Alumnus::ACTIVITIES[$a->activity_type][0] }}</x-badge><span class="truncate text-sm text-slate-600 dark:text-slate-300">{{ $a->institution }}</span></div>
                @if ($a->position)<p class="mt-1 text-xs text-slate-500">{{ $a->position }}</p>@endif
                @if ($a->testimonial)<p class="mt-4 border-l-2 border-emerald-300 pl-3 text-sm text-slate-600 italic dark:text-slate-300">“{{ \Illuminate\Support\Str::limit($a->testimonial, 160) }}”</p>@endif
            </div>
        @empty<div class="card sm:col-span-2 lg:col-span-3"><x-empty icon="award" title="Belum ada data alumni" /></div>@endforelse
    </div>
    <div class="mt-8">{{ $items->links() }}</div>
</div>
@endsection
