<x-customer-layout title="Masuk Akun">
    <div class="mx-auto max-w-md px-4 py-12 sm:px-6">
        <div class="card-surface p-6 sm:p-8">
            <div class="text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-forest-800 text-white shadow-sm">
                    <x-icon name="chef" class="h-6 w-6" />
                </span>
                <h1 class="mt-4 text-xl font-extrabold text-slate-900">Masuk ke {{ \App\Models\Setting::getValue('business_name', 'LauKita Catering') }}</h1>
                <p class="mt-1 text-sm text-slate-600">Masuk untuk mengelola operasional atau melihat riwayat pesanan Anda.</p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800 mb-1">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="email@domain.com" class="input-catering">
                </div>

                <div x-data="{ showPassword: false }">
                    <label for="password" class="block text-sm font-semibold text-slate-800 mb-1">Kata Sandi</label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'"
                               type="password"
                               id="password"
                               name="password"
                               required
                               placeholder="Masukkan kata sandi"
                               class="input-catering pr-12">
                        <button type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                :aria-pressed="showPassword.toString()"
                                class="absolute inset-y-0 right-1 my-auto inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-600 transition-colors hover:bg-cream-100 hover:text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta">
                            <span x-show="!showPassword">
                                <x-icon name="eye" class="h-5 w-5" />
                            </span>
                            <span x-show="showPassword" style="display: none;">
                                <x-icon name="eye-off" class="h-5 w-5" />
                            </span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember" class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" id="remember" name="remember" class="rounded border-slate-300 text-forest-700 focus:ring-forest-700">
                        <span>Ingat perangkat ini</span>
                    </label>
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-forest-800 hover:underline">Daftar Akun Pelanggan</a>
                </div>

                <button type="submit" class="btn-forest w-full">
                    <span>Masuk Sekarang</span>
                </button>
            </form>

            <!-- Akun Demo Development untuk Kemudahan Pengujian Role -->
            <div class="mt-6 border-t border-slate-200 pt-5" x-data>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Akses Cepat Akun Demo (Development)</p>
                <div class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
                    <button type="button"
                            @click="document.getElementById('email').value='owner@laukita.id'; document.getElementById('password').value='password123';"
                            class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-left font-semibold text-slate-800 hover:bg-forest-50 hover:border-forest-700">
                        <span class="block font-bold text-forest-900">Owner</span>
                        <span class="text-[11px] text-slate-600">Akun Owner</span>
                    </button>
                    <button type="button"
                            @click="document.getElementById('email').value='dapur@laukita.id'; document.getElementById('password').value='password123';"
                            class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-left font-semibold text-slate-800 hover:bg-forest-50 hover:border-forest-700">
                        <span class="block font-bold text-forest-900">Juru Masak</span>
                        <span class="text-[11px] text-slate-600">Akun Dapur</span>
                    </button>
                    <button type="button"
                            @click="document.getElementById('email').value='karyawan1@laukita.id'; document.getElementById('password').value='password123';"
                            class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-left font-semibold text-slate-800 hover:bg-forest-50 hover:border-forest-700">
                        <span class="block font-bold text-forest-900">Karyawan 1 (Pembayaran)</span>
                        <span class="text-[11px] text-slate-600">Akun Karyawan</span>
                    </button>
                    <button type="button"
                            @click="document.getElementById('email').value='pelanggan@laukita.id'; document.getElementById('password').value='password123';"
                            class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-left font-semibold text-slate-800 hover:bg-forest-50 hover:border-forest-700">
                        <span class="block font-bold text-forest-900">Pelanggan</span>
                        <span class="text-[11px] text-slate-600">Akun Pelanggan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>
