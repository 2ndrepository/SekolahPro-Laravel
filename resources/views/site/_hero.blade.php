{{-- Header halaman dalam: $title, $subtitle (opsional), $crumb (opsional) --}}
<section class="relative overflow-hidden bg-[#08201c]">
    <div class="pointer-events-none absolute -top-24 -left-20 size-96 rounded-full bg-emerald-500/30 blur-[100px]"></div>
    <div class="pointer-events-none absolute -right-20 -bottom-32 size-96 rounded-full bg-teal-500/25 blur-[100px]"></div>
    <div class="hero-pattern pointer-events-none absolute inset-0 opacity-30"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-emerald-200/80" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a><x-icon name="chevron-right" class="size-3" /><span class="text-white">{{ $crumb ?? $title }}</span>
        </nav>
        <h1 class="max-w-3xl text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ $title }}</h1>
        @if (! empty($subtitle))<p class="mt-3 max-w-2xl text-lg text-emerald-50/80">{{ $subtitle }}</p>@endif
    </div>
</section>
