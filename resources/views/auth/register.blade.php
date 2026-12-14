<x-customer-layout title="Daftar Akun Pelanggan">
    <div class="mx-auto max-w-md px-4 py-12 sm:px-6">
        <div class="card-surface p-6 sm:p-8">
            <h1 class="text-xl font-extrabold text-slate-900">Buat Akun Pelanggan</h1>
            <p class="mt-1 text-sm text-slate-600">Buat akun pelanggan untuk memesan katering, menyimpan alamat, dan memantau riwayat pesanan Anda.</p>

            <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-800 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap" class="input-catering">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-800 mb-1">Nomor WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx" class="input-catering">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800 mb-1">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com" class="input-catering">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800 mb-1">Kata Sandi</label>
                    <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter" class="input-catering">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-800 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi" class="input-catering">
                </div>

                <button type="submit" class="btn-forest w-full">
                    <span>Daftar Akun</span>
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-600">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-forest-800 hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</x-customer-layout>
