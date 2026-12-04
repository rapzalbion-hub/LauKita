@extends('layouts.dashboard')
@section('title', 'Profil')
@section('page-title', 'Profil Saya')

@section('content')
<div class="max-w-2xl space-y-6">

    {{-- Profile Info --}}
    <div class="bg-zinc-900 border border-white/10 rounded-lg p-6">
        <h2 class="font-semibold text-white mb-6">Informasi Profil</h2>

        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            {{-- Avatar --}}
            <div class="flex items-center gap-5 mb-6">
                <div class="relative">
                    <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                         class="w-20 h-20 rounded-full object-cover border-2 border-white/20">
                    <label for="avatar-input"
                           class="absolute inset-0 rounded-full bg-black/60 flex items-center justify-center
                                  opacity-0 hover:opacity-100 cursor-pointer transition">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </label>
                    <input type="file" id="avatar-input" name="avatar" accept="image/*" class="hidden"
                           onchange="previewAvatar(this)">
                </div>
                <div>
                    <p class="text-white font-medium">{{ $user->name }}</p>
                    <p class="text-white/40 text-sm">Klik foto untuk mengubah avatar</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">No. HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('phone') border-red-500 @enderror"
                           placeholder="08xxxxxxxxxx">
                    @error('phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 text-sm font-bold tracking-wider uppercase transition-colors">
                Simpan Perubahan
            </button>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="bg-zinc-900 border border-white/10 rounded-lg p-6">
        <h2 class="font-semibold text-white mb-6">Ubah Password</h2>

        <form action="{{ route('user.profile.password') }}" method="POST" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Password Lama *</label>
                <input type="password" name="current_password" required
                       class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('current_password') border-red-500 @enderror">
                @error('current_password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Password Baru *</label>
                <input type="password" name="password" required
                       class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('password') border-red-500 @enderror">
                @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" required
                       class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition">
            </div>

            <button type="submit"
                    class="border border-white/30 hover:border-white text-white px-6 py-3 text-sm font-medium transition">
                Ubah Password
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatar-preview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
