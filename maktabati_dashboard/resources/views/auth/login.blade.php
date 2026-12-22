<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head')
    <title>{{ __('Login') }} | {{ __('Maktabati') }}</title>
</head>
<body>
<div class="auth-page">
    @include('partials.lang-switch', ['class' => 'auth-lang'])

    <div class="auth-card">
        <div class="brand-logo"><span class="material-symbols-rounded">menu_book</span></div>
        <h1>{{ __('Maktabati') }}</h1>
        <p class="sub">{{ __('Library owner dashboard') }}</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="phone">{{ __('Phone number') }}</label>
                <input id="phone" name="phone" class="input" value="{{ old('phone') }}" placeholder="09xxxxxxxx" required autofocus>
                @error('phone')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password">{{ __('Password') }}</label>
                <input id="password" type="password" name="password" class="input" required>
                @error('password')<div class="error">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-accent">{{ __('Login') }}</button>
        </form>

        {{-- Mock account, remove when the backend login is connected --}}
        <div class="hint">{{ __('Demo account') }}: 0900000000 / 123456</div>
    </div>
</div>
</body>
</html>
