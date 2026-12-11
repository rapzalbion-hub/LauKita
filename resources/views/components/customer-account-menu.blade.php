@php($accountUser = auth()->user())

<div class="relative shrink-0">
    <button type="button"
            @click="accountMenuOpen = !accountMenuOpen"
            @keydown.escape.window="accountMenuOpen = false"
            :aria-expanded="accountMenuOpen.toString()"
            aria-controls="customer-account-dropdown"
            aria-label="Menu akun {{ $accountUser->name }}"
            class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700 sm:px-3">
        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-forest-100 text-xs font-extrabold text-forest-900" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($accountUser->name, 0, 1)) }}</span>
        <span class="hidden max-w-36 truncate sm:inline">{{ $accountUser->name }}</span>
        <svg class="h-4 w-4" :class="accountMenuOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
    </button>

    <div id="customer-account-dropdown"
         x-show="accountMenuOpen"
         @click.outside="accountMenuOpen = false"
         style="display: none;"
         class="absolute right-0 top-full z-50 mt-2 w-64 max-w-[calc(100vw-2rem)] rounded-xl border border-slate-200 bg-white p-3 shadow-lg">
        <p class="truncate px-3 py-2 text-sm font-bold text-slate-900">{{ $accountUser->name }}</p>
        <a href="{{ route('user.notifications') }}" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-forest-50">
            <x-icon name="bell" class="h-4 w-4 text-forest-800" /><span>Notifikasi</span>
        </a>
        <a href="{{ route('customer.profile.edit') }}" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
            <x-icon name="users" class="h-4 w-4 text-forest-800" />
            <span>Profil</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-200 pt-1">
            @csrf
            <button type="submit" class="inline-flex min-h-11 w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-semibold text-red-700 hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
                <x-icon name="logout" class="h-4 w-4" />
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>
