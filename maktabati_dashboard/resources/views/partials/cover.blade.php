@if (! empty($image))
    <img src="{{ $image }}" alt="" class="cover {{ $size ?? '' }}" style="object-fit:cover">
@else
    @php($c = \App\Support\BookCover::for($icon ?? null))
    <div class="cover {{ $size ?? '' }}" style="background: linear-gradient(135deg, {{ $c['from'] }}, {{ $c['to'] }})">
        <span class="material-symbols-rounded">{{ $c['icon'] }}</span>
    </div>
@endif
