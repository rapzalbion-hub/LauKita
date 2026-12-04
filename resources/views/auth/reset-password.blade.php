@extends('layouts.guest')
@section('title', 'Atur Ulang Kata Sandi')

@section('content')
    <h1 class="text-2xl font-extrabold text-slate-900">Atur ulang kata sandi</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-600">Buat kata sandi baru untuk akunmu.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="mb-1 block text-sm font-semibold text-slate-800">Alamat email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="email"
                   class="input-catering @error('email') border-red-600 @enderror">
            @error('email') <p class="mt-1 text-sm font-medium text-red-800">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-semibold text-slate-800">Kata sandi baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="input-catering @error('password') border-red-600 @enderror">
            @error('password') <p class="mt-1 text-sm font-medium text-red-800">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-semibold text-slate-800">Ulangi kata sandi baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input-catering">
        </div>
        <button type="submit" class="btn-forest min-h-11 w-full">Simpan kata sandi baru</button>
    </form>
@endsection
