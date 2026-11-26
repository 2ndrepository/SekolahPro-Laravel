@extends('layouts.site')
@section('meta_description', setting('seo_description'))

@section('content')
{{-- ===== HERO ===== --}}
<section class="relative overflow-hidden bg-[#08201c]" x-data="carousel({{ max(1, $sliders->count()) }})" @mouseenter="clearInterval(timer)" @mouseleave="play()">
    <div class="pointer-events-none absolute -top-40 -left-32 size-[34rem] rounded-full bg-emerald-500/30 blur-[120px]"></div>
    <div class="pointer-events-none absolute -right-32 -bottom-40 size-[30rem] rounded-full bg-teal-500/25 blur-[120px]"></div>
    <div class="hero-pattern pointer-events-none absolute inset-0 opacity-40"></div>

    @php $slides = $sliders->isNotEmpty() ? $sliders : collect([(object) ['title' => 'Selamat Datang di '.setting('school_name'), 'subtitle' => setting('school_tagline'), 'button_label' => 'Lihat PPDB', 'button_url' => route('ppdb.info'), 'image' => null]]); @endphp
    <div class="relative mx-auto grid min-h-[34rem] max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-20">
        <div class="relative z-10">
            @foreach ($slides as $i => $s)
                <div x-show="i === {{ $i }}" x-transition:enter="transition duration-500" x-transition:enter-start="translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" @if ($i) x-cloak @endif>
                    <span class="mb-5 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold tracking-wide text-emerald-200 ring-1 ring-white/20 backdrop-blur"><x-icon name="sparkles" class="size-3.5" /> {{ setting('school_name') }} · Akreditasi {{ setting('school_accreditation') }}</span>
                    <h1 class="text-4xl leading-[1.1] font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">{{ $s->title }}</h1>
                    @if ($s->subtitle)<p class="mt-5 max-w-xl text-lg text-emerald-50/80">{{ $s->subtitle }}</p>@endif
                    <div class="mt-8 flex flex-wrap gap-3">
                        @if ($s->button_label)<a href="{{ $s->button_url }}" class="btn btn-primary !px-6 !py-3 text-base">{{ $s->button_label }} <x-icon name="arrow-right" class="size-4" /></a>@endif
                        <a href="{{ route('page.show', 'profil-sekolah') }}" class="btn !bg-white/10 !px-6 !py-3 text-base text-white ring-1 ring-white/25 backdrop-blur hover:!bg-white/20">Profil Sekolah</a>
                    </div>
                </div>
            @endforeach
            @if ($sliders->count() > 1)
                <div class="mt-10 flex items-center gap-2">
                    @foreach ($sliders as $i => $s)<button type="button" @click="go({{ $i }})" class="h-2 rounded-full transition-all" :class="i === {{ $i }} ? 'w-8 bg-emerald-400' : 'w-2 bg-white/30'" aria-label="Slide {{ $i + 1 }}"></button>@endforeach
                </div>
            @endif
        </div>
        <div class="relative hidden lg:block">
            @foreach ($slides as $i => $s)
                <div x-show="i === {{ $i }}" x-transition.opacity.duration.500ms @if ($i) x-cloak @endif class="relative">
                    <div class="absolute -inset-3 rotate-3 rounded-[2rem] bg-gradient-to-br from-emerald-400/40 to-teal-400/10 blur-sm"></div>
                    <x-cover :src="$s->image ? upload_url($s->image) : null" icon="graduation-cap" class="relative aspect-[5/4] w-full rounded-[2rem] shadow-2xl ring-1 ring-white/20" :alt="$s->title" />
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== BANNER PPDB ===== --}}
@if ($batch)
<section class="relative z-10 mx-auto -mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="card overflow-hidden shadow-xl shadow-emerald-900/10">
        <div class="grid gap-6 p-6 sm:p-8 lg:grid-cols-[1fr_auto] lg:items-center">
            <div class="flex items-start gap-5">
                <span class="tone-emerald tile tile-solid hidden size-16 rounded-2xl sm:flex"><x-icon name="sparkles" class="size-8" /></span>
                <div>
                    <x-badge :tone="$batch->phaseTone()" dot>{{ $batch->phase() }}</x-badge>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">PPDB {{ $batch->year?->name }} — {{ $batch->name }}</h2>
                    <p class="mt-1 text-slate-600 dark:text-slate-300">Pendaftaran <b>{{ tgl($batch->start_date, 'd M') }} – {{ tgl($batch->end_date, 'd M Y') }}</b>@if ($batch->announcement_date) · Pengumuman <b>{{ tgl($batch->announcement_date, 'd M Y') }}</b>@endif</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ $batch->isOpen() ? route('ppdb.register') : route('ppdb.info') }}" class="btn btn-primary !px-6 !py-3">{{ $batch->isOpen() ? 'Daftar Sekarang' : 'Lihat Informasi' }} <x-icon name="arrow-right" class="size-4" /></a>
                <a href="{{ route('ppdb.result') }}" class="btn btn-secondary !px-6 !py-3">Cek Hasil</a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ===== STATISTIK ===== --}}
<section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($stats as [$label, $val, $ic])
            <div class="card p-6 text-center transition hover:-translate-y-1 hover:shadow-lg" x-data="countUp({{ $val }})">
                <span class="tone-emerald tile mx-auto size-12 rounded-2xl"><x-icon :name="$ic" class="size-6" /></span>
                <p class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900 tabular-nums dark:text-white" x-text="val.toLocaleString('id-ID')">0</p>
                <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ===== SAMBUTAN ===== --}}
<section class="mx-auto max-w-7xl px-4 pt-20 sm:px-6 lg:px-8">
    <div class="grid items-center gap-10 lg:grid-cols-[22rem_1fr]">
        <div class="relative mx-auto w-full max-w-sm">
            <div class="absolute -inset-3 -rotate-3 rounded-[2rem] bg-gradient-to-br from-emerald-400/30 to-teal-500/10"></div>
            <x-cover :src="$headmaster?->photoUrl()" icon="user-round" class="relative aspect-[4/5] w-full rounded-[2rem] shadow-xl" :alt="setting('headmaster_name')" />
        </div>
        <div>
            <span class="section-eyebrow"><x-icon name="quote" class="size-4" /> Sambutan Kepala Sekolah</span>
            <h2 class="section-title">Membangun generasi yang cerdas dan berkarakter</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600 dark:text-slate-300">{{ setting('headmaster_greeting') }}</p>
            <p class="mt-6 font-bold text-slate-900 dark:text-white">{{ setting('headmaster_name') }}</p>
            <p class="text-sm text-slate-500">Kepala {{ setting('school_name') }}</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-emerald-50 p-5 dark:bg-emerald-500/10"><p class="text-xs font-bold tracking-wider text-emerald-700 uppercase dark:text-emerald-300">Visi</p><p class="mt-1 text-sm text-slate-700 dark:text-slate-200">{{ setting('vision') }}</p></div>
                <div class="rounded-2xl bg-teal-50 p-5 dark:bg-teal-500/10"><p class="text-xs font-bold tracking-wider text-teal-700 uppercase dark:text-teal-300">Misi</p><p class="mt-1 line-clamp-4 text-sm text-slate-700 dark:text-slate-200">{{ \Illuminate\Support\Str::of(setting('mission'))->explode("\n")->first() }} … <a href="{{ route('page.show', 'visi-misi') }}" class="font-semibold text-teal-700 hover:underline dark:text-teal-300">selengkapnya</a></p></div>
            </div>
        </div>
    </div>
</section>

{{-- ===== JURUSAN ===== --}}
@if ($majors->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-24 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center"><span class="section-eyebrow">Program Unggulan</span><h2 class="section-title">Pilihan Jurusan</h2><p class="mt-3 text-slate-500">Kurikulum dan fasilitas pendukung untuk membangun minat dan bakat peserta didik.</p></div>
    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-{{ min(4, max(2, $majors->count())) }}">
        @foreach ($majors as $m)
            <div class="tone-{{ $m->color }} card group relative overflow-hidden p-6 transition hover:-translate-y-1 hover:shadow-xl">
                <div class="pointer-events-none absolute -top-10 -right-10 size-40 rounded-full opacity-20 blur-2xl transition group-hover:opacity-40" style="background: var(--tone-solid)"></div>
                <span class="tile tile-solid size-14 rounded-2xl"><x-icon :name="$m->icon" class="size-7" /></span>
                <h3 class="mt-5 text-xl font-bold text-slate-900 dark:text-white">{{ $m->name }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $m->description }}</p>
                <span class="mt-4 inline-block rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600 dark:bg-white/10 dark:text-slate-300">{{ $m->code }}</span>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ===== BERITA & PENGUMUMAN ===== --}}
<section class="mx-auto max-w-7xl px-4 pt-24 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4"><div><span class="section-eyebrow">Kabar Sekolah</span><h2 class="section-title">Berita Terbaru</h2></div><a href="{{ route('news.index') }}" class="btn btn-secondary hidden sm:inline-flex">Semua Berita <x-icon name="arrow-right" class="size-4" /></a></div>
    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        @if ($news->isNotEmpty())
            @php $main = $news->first(); @endphp
            <a href="{{ $main->url() }}" class="card group overflow-hidden transition hover:shadow-xl lg:col-span-2 lg:grid lg:grid-cols-2">
                <x-cover :src="$main->coverUrl()" icon="newspaper" class="aspect-[16/10] w-full lg:aspect-auto lg:h-full" :alt="$main->title" />
                <div class="flex flex-col p-6">
                    <div class="flex items-center gap-2"><x-badge :tone="$main->category ? $main->category->color : 'emerald'">{{ $main->category?->name ?? 'Berita' }}</x-badge><span class="text-xs text-slate-500">{{ tgl($main->published_at, 'd M Y') }}</span></div>
                    <h3 class="mt-3 text-2xl leading-snug font-bold text-slate-900 transition group-hover:text-emerald-700 dark:text-white">{{ $main->title }}</h3>
                    <p class="mt-3 line-clamp-4 flex-1 text-slate-600 dark:text-slate-300">{{ $main->excerpt ?: excerpt($main->content, 200) }}</p>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-emerald-700 dark:text-emerald-400">Baca selengkapnya <x-icon name="arrow-right" class="size-4" /></span>
                </div>
            </a>
        @endif
        <div class="card p-6">
            <h3 class="flex items-center gap-2 text-lg font-bold text-slate-900 dark:text-white"><x-icon name="megaphone" class="size-5 text-emerald-600" /> Pengumuman</h3>
            <ul class="mt-4 divide-y divide-slate-100 dark:divide-white/10">
                @forelse ($announcements as $a)
                    <li><a href="{{ $a->url() }}" class="block py-3 transition hover:text-emerald-700"><p class="line-clamp-2 text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $a->title }}</p><p class="mt-0.5 text-xs text-slate-500">{{ tgl($a->published_at, 'd M Y') }}</p></a></li>
                @empty<li class="py-6 text-center text-sm text-slate-500">Belum ada pengumuman.</li>@endforelse
            </ul>
        </div>
        @foreach ($news->skip(1) as $n)
            <a href="{{ $n->url() }}" class="card group overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
                <x-cover :src="$n->coverUrl()" icon="newspaper" class="aspect-[16/9] w-full" :alt="$n->title" />
                <div class="p-5"><div class="flex items-center gap-2"><x-badge :tone="$n->category?->color ?? 'emerald'">{{ $n->category?->name ?? 'Berita' }}</x-badge><span class="text-xs text-slate-500">{{ tgl($n->published_at, 'd M Y') }}</span></div>
                    <h3 class="mt-2 line-clamp-2 font-bold text-slate-900 group-hover:text-emerald-700 dark:text-white">{{ $n->title }}</h3></div>
            </a>
        @endforeach
    </div>
</section>

{{-- ===== AGENDA ===== --}}
@if ($events->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-24 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4"><div><span class="section-eyebrow">Jadwal</span><h2 class="section-title">Agenda Mendatang</h2></div><a href="{{ route('agenda.public') }}" class="btn btn-secondary hidden sm:inline-flex">Kalender Lengkap <x-icon name="arrow-right" class="size-4" /></a></div>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($events as $e)
            <div class="tone-{{ $e->tone() }} card flex gap-4 p-5 transition hover:-translate-y-1 hover:shadow-lg">
                <div class="tile tile-solid h-16 w-14 shrink-0 flex-col rounded-2xl leading-none"><span class="text-2xl font-extrabold">{{ $e->start_date->format('d') }}</span><span class="mt-1 text-[10px] font-bold uppercase">{{ tgl($e->start_date, 'M') }}</span></div>
                <div class="min-w-0"><x-badge :tone="$e->tone()">{{ $e->categoryLabel() }}</x-badge><p class="mt-1.5 line-clamp-2 text-sm font-bold text-slate-900 dark:text-white">{{ $e->title }}</p>@if ($e->location)<p class="mt-0.5 truncate text-xs text-slate-500">📍 {{ $e->location }}</p>@endif</div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ===== FASILITAS ===== --}}
@if ($facilities->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-24 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center"><span class="section-eyebrow">Sarana & Prasarana</span><h2 class="section-title">Fasilitas Sekolah</h2></div>
    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($facilities as $f)
            <div class="card group overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
                <x-cover :src="$f->imageUrl()" :icon="$f->icon" class="aspect-[16/10] w-full transition duration-500 group-hover:scale-105" :alt="$f->name" />
                <div class="relative bg-white p-5 dark:bg-[#0e1816]"><h3 class="font-bold text-slate-900 dark:text-white">{{ $f->name }}</h3><p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $f->description }}</p></div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ===== PRESTASI ===== --}}
@if ($achievements->isNotEmpty())
<section class="mt-24 bg-gradient-to-b from-emerald-50 to-white py-20 dark:from-emerald-500/5 dark:to-transparent">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4"><div><span class="section-eyebrow"><x-icon name="trophy" class="size-4" /> Kebanggaan Kami</span><h2 class="section-title">Prestasi Terbaru</h2></div><a href="{{ route('achievements.public') }}" class="btn btn-secondary hidden sm:inline-flex">Semua Prestasi</a></div>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($achievements as $a)
                <div class="card p-6 transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="tone-amber tile tile-solid size-12 rounded-2xl"><x-icon name="medal" class="size-6" /></span>
                    <p class="mt-4 text-xs font-bold tracking-wider text-amber-600 uppercase">{{ \App\Models\Achievement::LEVELS[$a->level] ?? $a->level }} · {{ $a->year }}</p>
                    <h3 class="mt-1 line-clamp-3 font-bold text-slate-900 dark:text-white">{{ $a->title }}</h3>
                    @if ($a->person)<p class="mt-2 text-sm text-slate-500">{{ $a->person }}</p>@endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== GALERI ===== --}}
@if ($galleries->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-24 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4"><div><span class="section-eyebrow">Dokumentasi</span><h2 class="section-title">Galeri Kegiatan</h2></div><a href="{{ route('gallery.index') }}" class="btn btn-secondary hidden sm:inline-flex">Semua Album</a></div>
    <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-3">
        @foreach ($galleries as $g)
            <a href="{{ route('gallery.show', $g->id) }}" class="group relative aspect-[4/3] overflow-hidden rounded-2xl">
                <x-cover :src="$g->coverUrl()" icon="image" class="size-full transition duration-500 group-hover:scale-110" :alt="$g->title" />
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-4"><p class="line-clamp-2 font-bold text-white">{{ $g->title }}</p><p class="text-xs text-emerald-200">{{ $g->photos_count }} foto</p></div>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- ===== TESTIMONI ALUMNI ===== --}}
@if ($testimonials->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 pt-24 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center"><span class="section-eyebrow">Kata Alumni</span><h2 class="section-title">Cerita dari Lulusan Kami</h2></div>
    <div class="mt-10 grid gap-5 lg:grid-cols-3">
        @foreach ($testimonials as $t)
            <figure class="card p-6"><x-icon name="quote" class="size-8 text-emerald-300" /><blockquote class="mt-3 text-slate-700 dark:text-slate-200">{{ $t->testimonial }}</blockquote>
                <figcaption class="mt-5 flex items-center gap-3"><span class="tone-emerald tile tile-solid size-11 rounded-full text-sm font-bold">{{ $t->initials() }}</span><span><b class="block text-sm text-slate-900 dark:text-white">{{ $t->name }}</b><span class="text-xs text-slate-500">Angkatan {{ $t->graduation_year }} · {{ $t->institution }}</span></span></figcaption></figure>
        @endforeach
    </div>
</section>
@endif

{{-- ===== CTA ===== --}}
<section class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-700 to-teal-700 px-6 py-14 text-center text-white shadow-2xl sm:px-14">
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-40"></div>
        <div class="pointer-events-none absolute -top-20 -right-20 size-72 rounded-full bg-white/10 blur-3xl"></div>
        <h2 class="relative text-3xl font-extrabold tracking-tight sm:text-4xl">Siap bergabung bersama kami?</h2>
        <p class="relative mx-auto mt-3 max-w-xl text-emerald-50/90">Daftar PPDB secara online — mudah, transparan, dan dapat dipantau kapan saja dari rumah.</p>
        <div class="relative mt-8 flex flex-wrap justify-center gap-3"><a href="{{ route('ppdb.info') }}" class="btn !bg-white !px-7 !py-3 text-base text-emerald-800 hover:!bg-emerald-50">Informasi PPDB</a><a href="{{ route('contact') }}" class="btn !bg-white/10 !px-7 !py-3 text-base text-white ring-1 ring-white/30 hover:!bg-white/20">Hubungi Kami</a></div>
    </div>
</section>
@endsection
