<div class="lang-switch {{ $class ?? '' }}">
    <a href="{{ route('lang', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">AR</a>
    <a href="{{ route('lang', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
</div>
