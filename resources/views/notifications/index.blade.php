@extends('layouts.app')

@section('content')
<main class="container py-5" style="max-width: 920px">
    <h1 class="h3 mb-4">Notifikasi</h1>
    @forelse($notifications as $notification)
        <article class="card mb-3 {{ $notification->read_at ? '' : 'border-warning' }}">
            <div class="card-body d-flex justify-content-between gap-3">
                <div>
                    <h2 class="h6 mb-1">{{ $notification->data['title'] ?? 'Informasi LauKita' }}</h2>
                    <p class="mb-1">{{ $notification->data['message'] ?? '' }}</p>
                    <small class="text-muted">{{ $notification->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</small>
                </div>
                @if(!$notification->read_at)
                    <form method="POST" action="{{ route('user.notifications.read', $notification->id) }}">@csrf<button class="btn btn-sm btn-outline-secondary">Tandai dibaca</button></form>
                @endif
                @if(!empty($notification->data['action_url']))<a class="btn btn-sm btn-outline-primary align-self-start" href="{{ $notification->data['action_url'] }}">Buka</a>@endif
            </div>
        </article>
    @empty
        <div class="card"><div class="card-body text-muted">Belum ada notifikasi.</div></div>
    @endforelse
    {{ $notifications->links() }}
</main>
@endsection
