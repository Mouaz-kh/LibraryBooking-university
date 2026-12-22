@extends('layouts.app')

@section('title', __('Notifications'))

@section('content')
    <p class="muted">{{ __('You get a notification for every new borrow request.') }}</p>

    <div class="card">
        @forelse ($notifications as $n)
            <a href="{{ route('orders.index') }}" class="notif {{ $n['read'] ? '' : 'unread' }}">
                <div class="notif-icon"><span class="material-symbols-rounded">shopping_bag</span></div>
                <div>
                    <div class="notif-title">{{ $n['title'] }}</div>
                    <div class="muted">{{ $n['body'] }} · {{ \Carbon\Carbon::parse($n['created_at'])->diffForHumans() }}</div>
                </div>
                @unless ($n['read'])<span class="dot"></span>@endunless
            </a>
        @empty
            <div class="empty">{{ __('No notifications.') }}</div>
        @endforelse
    </div>
@endsection
