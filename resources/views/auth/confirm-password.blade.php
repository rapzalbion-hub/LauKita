<x-guest-layout>
    <h1 class="text-xl font-extrabold text-slate-900">Konfirmasi kata sandi</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-600">Untuk melanjutkan ke bagian aman ini, masukkan kembali kata sandi akunmu.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-5 space-y-4">
        @csrf
        <div>
            <x-input-label for="password" :value="__('Kata sandi')" />
            <x-text-input id="password" class="mt-1 block min-h-11 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end">
            <x-primary-button class="min-h-11 justify-center">Konfirmasi</x-primary-button>
        </div>
    </form>
</x-guest-layout>
