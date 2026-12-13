@php
    $layoutComponent = auth()->user()->isPelanggan() ? 'customer-layout' : 'dashboard-layout';
@endphp

<x-dynamic-component :component="$layoutComponent" title="Notifikasi">
    <section class="mx-auto w-full max-w-4xl space-y-5">
        <header class="flex flex-col gap-3 border-b border-forest-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="inline-flex items-center gap-2 text-sm font-semibold text-warm-brown">
                    <x-icon name="bell" class="h-4 w-4 text-terracotta" />
                    Pusat pemberitahuan
                </p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-dark-brown sm:text-3xl">Notifikasi</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Informasi terbaru tentang pesanan dan aktivitas akun Anda.
                </p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full border border-forest-200 bg-white px-3 py-1.5 text-xs font-semibold text-warm-brown">
                {{ $notifications->total() }} pemberitahuan
            </span>
        </header>

        @if($notifications->isNotEmpty())
            <div class="overflow-hidden rounded-xl border border-forest-200 bg-white shadow-sm">
                @foreach($notifications as $notification)
                    @php($isUnread = ! $notification->read_at)
                    <article class="flex flex-col gap-4 border-b border-forest-200 p-4 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:p-5 {{ $isUnread ? 'border-l-4 border-l-terracotta bg-orange-50/60' : 'bg-white' }}">
                        <div class="flex min-w-0 gap-3">
                            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $isUnread ? 'bg-orange-100 text-terracotta' : 'bg-cream-100 text-warm-brown' }}">
                                <x-icon :name="$isUnread ? 'bell' : 'check-circle'" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-sm font-bold text-dark-brown sm:text-base">
                                        {{ $notification->data['title'] ?? 'Informasi LauKita' }}
                                    </h2>
                                    @if($isUnread)
                                        <span class="rounded-full bg-orange-100 px-2 py-0.5 text-[11px] font-bold text-orange-900">Baru</span>
                                    @endif
                                </div>
                                @if(!empty($notification->data['message']))
                                    <p class="mt-1.5 break-words text-sm leading-6 text-slate-700">{{ $notification->data['message'] }}</p>
                                @endif
                                <time datetime="{{ $notification->created_at->toIso8601String() }}" class="mt-2 block text-xs font-medium text-slate-500">
                                    {{ $notification->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                </time>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-wrap gap-2 sm:pl-12">
                            @if($isUnread)
                                <form method="POST" action="{{ route('user.notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-forest-300 bg-white px-3 text-xs font-semibold text-warm-brown transition-colors hover:border-terracotta hover:bg-cream-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endif
                            @if(!empty($notification->data['action_url']))
                                <a href="{{ $notification->data['action_url'] }}" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-warm-brown px-3 text-xs font-bold text-white transition-colors hover:bg-dark-brown focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-brown">
                                    Buka
                                    <x-icon name="arrow-right" class="ml-1.5 h-3.5 w-3.5" />
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <nav aria-label="Halaman notifikasi" class="pt-1">
                {{ $notifications->links() }}
            </nav>
        @else
            <div class="rounded-xl border border-dashed border-forest-300 bg-white px-5 py-12 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-cream-100 text-warm-brown">
                    <x-icon name="bell" class="h-5 w-5" />
                </span>
                <h2 class="mt-4 text-base font-bold text-dark-brown">Belum ada notifikasi</h2>
                <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-600">
                    Pemberitahuan pesanan dan aktivitas akun akan muncul di sini.
                </p>
            </div>
        @endif
    </section>
</x-dynamic-component>
