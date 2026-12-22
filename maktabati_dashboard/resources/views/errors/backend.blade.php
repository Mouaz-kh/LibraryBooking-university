<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head')
    <title>{{ __('Maktabati') }}</title>
</head>
<body>
<div class="auth-page">
    <div class="auth-card" style="text-align:center">
        <div class="brand-logo" style="background:var(--error)"><span class="material-symbols-rounded">cloud_off</span></div>
        <h1>{{ __('Something went wrong') }}</h1>
        <p class="sub">{{ $message }}</p>
        <a href="{{ url()->current() }}" class="btn btn-accent">{{ __('Try again') }}</a>
    </div>
</div>
</body>
</html>
