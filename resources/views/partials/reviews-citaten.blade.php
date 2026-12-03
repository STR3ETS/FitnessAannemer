{{-- Wisselende klantcitaten uit config/reviews.php. Alle citaten liggen in dezelfde rastercel,
     zodat het blok niet van hoogte verspringt; app.js wisselt welke zichtbaar is. --}}
@php
    $licht = $licht ?? false;
    $groot = $groot ?? false;
    $links = $links ?? false;
@endphp
<div class="review-rotator grid {{ $groot ? 'max-w-2xl' : 'max-w-md' }} {{ $links ? '' : 'mx-auto' }} {{ $class ?? '' }}">
    @foreach(config('reviews.citaten') as $i => $c)
    <figure class="review-quote col-start-1 row-start-1 transition-opacity duration-700 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}" @if($i > 0) aria-hidden="true" @endif>
        <blockquote class="{{ $groot ? 'text-lg lg:text-2xl font-semibold leading-snug' : 'text-xs italic leading-relaxed' }} {{ $licht ? ($groot ? 'text-secondary' : 'text-secondary/70') : ($groot ? 'text-white' : 'text-white/80') }}">&ldquo;{{ $c['citaat'] }}&rdquo;</blockquote>
        <figcaption class="{{ $groot ? 'text-xs mt-4' : 'text-[11px] mt-1' }} {{ $licht ? 'text-secondary/50' : 'text-white/50' }}" style="font-family: 'Inter'">{{ $c['naam'] }}@if(!empty($c['rol'])), {{ $c['rol'] }}@endif</figcaption>
    </figure>
    @endforeach
</div>
