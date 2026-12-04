<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun') - LauKita Catering</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-canvas min-h-screen px-4 py-8 text-slate-900 antialiased sm:px-6 sm:py-12">
    <main class="mx-auto flex min-h-[calc(100vh-4rem)] w-full max-w-md flex-col justify-center">
        <a href="{{ route('home') }}" class="mx-auto mb-6 inline-flex min-h-11 items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" aria-label="LauKita Catering, beranda">
            <img src="{{ asset('images/logo.webp') }}" alt="LauKita Catering Lezat, Untuk Kita" width="380" height="254" class="h-24 w-auto max-w-[144px] object-contain">
        </a>
        <div class="card-surface p-6 sm:p-8">
            @yield('content'){{ $slot ?? '' }}
        </div>
    </main>
</body>
</html>
