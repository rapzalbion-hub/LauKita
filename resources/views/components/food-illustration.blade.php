@props(['code' => 'PKT-A', 'name' => 'Menu LauKita', 'class' => 'h-44 w-full', 'photoPath' => null])

@php
    $upperCode = strtoupper((string) $code);
    $lowerName = strtolower((string) $name);

    if ($photoPath && str_starts_with($photoPath, 'images/') && is_file(public_path($photoPath))) {
        $imgSrc = asset($photoPath);
    } elseif ($photoPath && \App\Services\MediaStorage::exists($photoPath)) {
        $imgSrc = \App\Services\MediaStorage::url($photoPath);
    } elseif (str_contains($upperCode, 'TMP-BESAR') || str_contains($lowerName, 'tumpeng besar')) {
        $imgSrc = asset('images/tumpengBesar.webp');
    } elseif (str_contains($upperCode, 'TMP') || str_contains($lowerName, 'tumpeng')) {
        $imgSrc = asset('images/tumpengMini.webp');
    } elseif (str_contains($upperCode, 'PKT-C') || str_contains($lowerName, 'paket c')) {
        $imgSrc = asset('images/paketC.webp');
    } elseif (str_contains($upperCode, 'PKT-B') || str_contains($lowerName, 'paket b')) {
        $imgSrc = asset('images/paketB.webp');
    } elseif (str_contains($upperCode, 'PKT-A') || str_contains($lowerName, 'paket a')) {
        $imgSrc = asset('images/paketA.webp');
    } else {
        $imgSrc = asset('images/detailHidangan.webp');
    }
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden bg-cream-100 flex items-center justify-center {$class}"]) }}>
    <img src="{{ $imgSrc }}"
         alt="Foto {{ $name }}"
         width="500"
         height="333"
         loading="lazy"
         class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
</div>
