@props(['src' => null, 'icon' => 'image', 'tone' => 'emerald', 'alt' => ''])
@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'tone-'.$tone.' relative flex items-center justify-center overflow-hidden']) }} style="background: linear-gradient(135deg, color-mix(in srgb, var(--tone-solid) 85%, #fff 0%), color-mix(in srgb, var(--tone-solid) 55%, #0f172a))">
        <div class="hero-pattern absolute inset-0 opacity-50"></div>
        <x-icon :name="$icon" class="relative size-1/3 text-white/90" />
    </div>
@endif
