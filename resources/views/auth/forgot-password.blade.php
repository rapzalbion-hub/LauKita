@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
<div>
    <h2 class="font-bebas text-4xl tracking-wider text-white mb-2">Lupa Password?</h2>
    <p class="text-white/40 text-sm mb-8">Masukkan emailmu dan kami akan mengirimkan link reset password.</p>

    @if (session('status'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded text-sm mb-6">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label class="block text-white/70 text-xs font-medium tracking-wider uppercase mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full bg-white/5 border border-white/10 text-white placeholder-white/30 px-4 py-3 text-sm
                          focus:outline-none focus:border-red-500 transition @error('email') border-red-500 @enderror"
                   placeholder="email@example.com">
            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <button type="submit"
                class="w-full bg-red-600 hover:bg-red-700 text-white py-4 font-bold tracking-widest uppercase text-sm transition-colors">
            Kirim Link Reset
        </button>
    </form>

    <p class="text-white/40 text-sm text-center mt-8">
        <a href="{{ route('login') }}" class="text-white hover:text-red-400 transition border-b border-white/30">← Kembali ke Login</a>
    </p>
</div>
@endsection
