<x-customer-layout title="Akun Saya">
    @php($user = auth()->user())

    <main id="main-content" class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 sm:py-12">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="account-heading">
            <div class="border-b border-slate-200 bg-cream-50 px-5 py-6 sm:px-8">
                <p class="text-sm font-semibold text-forest-800">Akun pelanggan</p>
                <h1 id="account-heading" class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Informasi akun</h1>
                <p class="mt-2 text-sm text-slate-600">Anda masuk menggunakan akun berikut.</p>
            </div>

            <dl class="divide-y divide-slate-100 px-5 sm:px-8">
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-semibold text-slate-600">Nama</dt>
                    <dd class="mt-1 break-words text-sm font-bold text-slate-900 sm:col-span-2 sm:mt-0">{{ $user->name }}</dd>
                </div>
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-semibold text-slate-600">Email</dt>
                    <dd class="mt-1 break-words text-sm font-bold text-slate-900 sm:col-span-2 sm:mt-0">{{ $user->email }}</dd>
                </div>
                @if($user->phone)
                    <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-semibold text-slate-600">Nomor WhatsApp</dt>
                        <dd class="mt-1 break-words text-sm font-bold text-slate-900 sm:col-span-2 sm:mt-0">{{ $user->phone }}</dd>
                    </div>
                @endif
            </dl>

            <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-5 sm:flex-row sm:px-8">
                <a href="{{ route('customer.orders.index') }}" class="btn-forest min-h-11 justify-center">
                    <x-icon name="orders" class="h-4 w-4" />
                    <span>Riwayat Pesanan Saya</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700 sm:w-auto">
                        <x-icon name="logout" class="h-4 w-4" />
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </section>
    </main>
</x-customer-layout>
