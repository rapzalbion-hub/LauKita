@extends('layouts.guest')
@section('title', 'Reset Password')

@section('content')
<div>
    <h2 class="font-bebas text-4xl tracking-wider text-white mb-2">Reset Password</h2>
    <p class="text-white/40 text-sm mb-8">Masukkan password baru kamu.</p>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="block text-white/70 text-xs font-medium tracking-wider uppercase mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                   class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('email') border-red-500 @enderror">
            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-white/70 text-xs font-medium tracking-wider uppercase mb-2">Password Baru</label>
            <input type="password" name="password" required
                   class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('password') border-red-500 @enderror">
            @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-white/70 text-xs font-medium tracking-wider uppercase mb-2">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition">
        </div>
        <button type="submit"
                class="w-full bg-red-600 hover:bg-red-700 text-white py-4 font-bold tracking-widest uppercase text-sm transition-colors">
            Reset Password
        </button>
    </form>
</div>
@endsection
