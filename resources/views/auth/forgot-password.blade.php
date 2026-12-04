@extends('layouts.guest')
@section('title', 'Lupa Kata Sandi')

@section('content')
    <h1 class="text-2xl font-extrabold text-slate-900">Lupa kata sandi?</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-600">Masukkan alamat email akunmu. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>

    @if (session('status'))
        <div class="mt-5 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-1 block text-sm font-semibold text-slate-800">Alamat email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="email@contoh.com"
                   class="input-catering @error('email') border-red-600 @enderror">
            @error('email') <p class="mt-1 text-sm font-medium text-red-800">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn-forest min-h-11 w-full">Kirim tautan reset</button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="font-semibold text-forest-800 underline decoration-forest-300 underline-offset-2 hover:text-forest-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700">Kembali ke halaman masuk</a>
    </p>
@endsection
