@extends('layouts.dashboard')
@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-6">
        <p class="text-white/40 text-sm">{{ $notifications->total() }} notifikasi</p>
        <form action="{{ route('user.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="text-white/40 hover:text-white text-xs transition border-b border-white/20 pb-px">
                Tandai semua dibaca
            </button>
        </form>
    </div>

    @if($notifications->isEmpty())
        <div class="bg-zinc-900 border border-white/10 rounded-lg py-16 text-center">
            <p class="text-white/30 text-sm">Tidak ada notifikasi.</p>
        </div>
    @else
        <div class="bg-zinc-900 border border-white/10 rounded-lg divide-y divide-white/5">
            @foreach($notifications as $notif)
                <div class="flex items-start gap-4 px-5 py-4 {{ !$notif->is_read ? 'bg-red-600/5' : '' }}">
                    <div class="w-9 h-9 rounded-full bg-zinc-800 border border-white/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-0.5">
                            <p class="text-white font-medium text-sm">{{ $notif->title }}</p>
                            @if(!$notif->is_read)
                                <span class="w-2 h-2 bg-red-500 rounded-full flex-shrink-0"></span>
                            @endif
                        </div>
                        <p class="text-white/50 text-xs leading-relaxed">{{ $notif->message }}</p>
                        <p class="text-white/20 text-xs mt-1.5">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                    @if($notif->url)
                        <a href="{{ $notif->url }}" class="text-white/30 hover:text-white text-xs transition flex-shrink-0 mt-0.5">
                            →
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
