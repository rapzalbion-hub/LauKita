<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Auth') — NOVUSNINE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-white font-space antialiased min-h-screen flex">

    {{-- Left Panel (decorative) --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/20 via-black to-black"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center">
                <h1 class="font-bebas text-[120px] leading-none text-white tracking-widest opacity-10 select-none">
                    NOVUS<br>NINE
                </h1>
            </div>
        </div>
        {{-- Grid pattern overlay --}}
        <div class="absolute inset-0 opacity-5"
             style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 40px 40px;"></div>
        {{-- Brand logo --}}
        <div class="absolute top-8 left-8">
            <a href="{{ route('home') }}" class="font-bebas text-3xl text-white tracking-widest">NOVUSNINE</a>
        </div>
        {{-- Tagline --}}
        <div class="absolute bottom-8 left-8 right-8">
            <p class="text-white/30 text-sm font-light leading-relaxed">
                Premium streetwear.<br>
                Limited drops. Unlimited style.
            </p>
        </div>
    </div>

    {{-- Right Panel (form) --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center px-8 py-16 min-h-screen">
        <div class="w-full max-w-md">
            {{-- Mobile logo --}}
            <div class="lg:hidden mb-8 text-center">
                <a href="{{ route('home') }}" class="font-bebas text-3xl tracking-widest">NOVUSNINE</a>
            </div>

            @yield('content')
        </div>
    </div>

</body>
</html>
