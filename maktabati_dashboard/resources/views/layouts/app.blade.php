<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head')
    <title>@yield('title') | {{ __('Maktabati') }}</title>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo"><span class="material-symbols-rounded">menu_book</span></div>
            <span>{{ __('Maktabati') }}</span>
        </div>

        @php($nav = [
            ['books.index', 'books*', 'library_books', 'Books'],
            ['orders.index', 'orders*', 'receipt_long', 'Orders'],
            ['reports.index', 'reports*', 'bar_chart', 'Reports'],
            ['notifications.index', 'notifications*', 'notifications', 'Notifications'],
        ])
        @foreach ($nav as [$route, $pattern, $icon, $label])
            <a href="{{ route($route) }}" class="nav-link {{ request()->is($pattern) ? 'active' : '' }}">
                <span class="material-symbols-rounded">{{ $icon }}</span>
                <span class="label">{{ __($label) }}</span>
                @if ($route === 'notifications.index' && $unreadCount > 0)
                    <span class="badge">{{ $unreadCount }}</span>
                @endif
            </a>
        @endforeach

        <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
            @csrf
            <button type="submit" class="nav-link">
                <span class="material-symbols-rounded">logout</span>
                <span class="label">{{ __('Logout') }}</span>
            </button>
        </form>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>@yield('title')</h1>
            <div class="topbar-actions">
                @include('partials.lang-switch')
                <a href="{{ route('notifications.index') }}" class="icon-btn" title="{{ __('Notifications') }}">
                    <span class="material-symbols-rounded">notifications</span>
                    @if ($unreadCount > 0)<span class="badge">{{ $unreadCount }}</span>@endif
                </a>
                <div class="user-chip">
                    <div class="avatar"><span class="material-symbols-rounded">person</span></div>
                    <span>{{ session('admin.name') }}</span>
                </div>
            </div>
        </header>

        <main class="content">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
