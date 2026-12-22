@php($c = \App\Support\BookCover::for($category))
<div class="cover {{ $size ?? '' }}" style="background: linear-gradient(135deg, {{ $c['from'] }}, {{ $c['to'] }})">
    <span class="material-symbols-rounded">{{ $c['icon'] }}</span>
</div>
