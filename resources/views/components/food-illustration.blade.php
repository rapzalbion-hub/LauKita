@props(['code' => 'PKT-A', 'name' => 'Menu AyamQu', 'class' => 'h-44 w-full', 'photoPath' => null])

@php
    $upperCode = strtoupper((string) $code);
    $lowerName = strtolower((string) $name);

    if ($photoPath && str_starts_with($photoPath, 'images/')) {
        $imgSrc = asset($photoPath);
    } elseif ($photoPath) {
        $imgSrc = asset('storage/' . $photoPath);
    } elseif (str_contains($upperCode, 'HERO') || str_contains($lowerName, 'hidangan utama')) {
        $imgSrc = asset('images/hero-banner.webp');
    } elseif (str_contains($upperCode, 'TMP-BESAR') || str_contains($lowerName, 'tumpeng besar')) {
        $imgSrc = asset('images/tumpeng-besar.webp');
    } elseif (str_contains($upperCode, 'TMP') || str_contains($lowerName, 'tumpeng')) {
        $imgSrc = asset('images/tumpeng-mini.webp');
    } elseif (str_contains($upperCode, 'PKT-C') || str_contains($lowerName, 'paket c')) {
        $imgSrc = asset('images/paket-c.webp');
    } elseif (str_contains($upperCode, 'PKT-B') || str_contains($lowerName, 'paket b')) {
        $imgSrc = asset('images/paket-b.webp');
    } else {
        $imgSrc = asset('images/paket-a.webp');
    }
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden bg-cream-100 flex items-center justify-center {$class}"]) }}>
    <img src="{{ $imgSrc }}"
         alt="Foto {{ $name }}"
         width="400"
         height="280"
         loading="lazy"
         class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
</div>
