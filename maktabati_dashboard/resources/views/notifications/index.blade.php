@extends('layouts.app')

@section('title', __('Notifications'))

@section('content')
    <div class="toolbar">
        <span class="muted" style="flex:1">{{ __('You get a notification for every new borrow request.') }}</span>
        {{-- Mock only: simulate a request from the mobile app. Remove when the backend is connected. --}}
        <form method="POST" action="{{ route('notifications.simulate') }}" style="flex:0">
            @csrf
            <button class="btn btn-outline"><span class="material-symbols-rounded">science</span>{{ __('Simulate new request') }}</button>
        </form>
        <form method="POST" action="{{ route('mock.reset') }}" style="flex:0">
            @csrf
            <button class="btn btn-outline"><span class="material-symbols-rounded">restart_alt</span>{{ __('Reset mock data') }}</button>
        </form>
    </div>

    <div class="card">
        @forelse ($notifications as $n)
            <a href="{{ route('orders.index') }}" class="notif {{ $n['read'] ? '' : 'unread' }}">
                <div class="notif-icon"><span class="material-symbols-rounded">shopping_bag</span></div>
                <div>
                    <div class="notif-title">{{ __('New borrow request #:id', ['id' => $n['order_id']]) }}</div>
                    <div class="muted">{{ __('From') }}: {{ $n['borrower_name'] }} · {{ \Carbon\Carbon::parse($n['created_at'])->diffForHumans() }}</div>
                </div>
                @unless ($n['read'])<span class="dot"></span>@endunless
            </a>
        @empty
            <div class="empty">{{ __('No notifications.') }}</div>
        @endforelse
    </div>
@endsection
