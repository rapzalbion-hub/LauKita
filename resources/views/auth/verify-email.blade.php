<x-guest-layout>
    <h1 class="text-xl font-extrabold text-slate-900">Verifikasi alamat email</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-600">
        Buka tautan verifikasi yang kami kirim ke emailmu untuk melanjutkan. Jika belum menerima email, kamu bisa meminta tautan baru.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900" role="status">
            Tautan verifikasi baru sudah dikirim ke alamat email akunmu.
        </div>
    @endif

    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="min-h-11 justify-center">Kirim ulang tautan verifikasi</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg px-3 text-sm font-semibold text-slate-700 underline underline-offset-2 hover:text-slate-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
