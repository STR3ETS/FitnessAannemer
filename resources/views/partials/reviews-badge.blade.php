{{-- Google-reviewscore. Cijfers, link en citaten staan in config/reviews.php.
     Opties: class, licht (lichte achtergrond), links (links uitgelijnd), citaat (citaten eronder). --}}
@php
    $licht = $licht ?? false;
    $links = $links ?? false;
@endphp
<div class="{{ $links ? 'text-left' : 'text-center' }} {{ $class ?? '' }}">
    <a href="{{ config('reviews.url') }}" target="_blank" rel="noopener" class="group inline-flex flex-wrap items-center {{ $links ? 'justify-start' : 'justify-center' }} gap-x-2.5 gap-y-1" aria-label="Beoordeeld met 5 van de 5 sterren op basis van meer dan 30 Google reviews (opent in een nieuw tabblad)">
        <span class="flex items-center gap-0.5 text-[#FBBC05] text-xs" aria-hidden="true">
            @for($i = 0; $i < 5; $i++)<i class="fa-solid fa-star"></i>@endfor
        </span>
        <span class="{{ $licht ? 'text-secondary' : 'text-white' }} text-xs font-semibold" style="font-family: 'Inter'">{{ config('reviews.score') }}</span>
        <span class="{{ $licht ? 'text-secondary/70 group-hover:text-secondary' : 'text-white/60 group-hover:text-white' }} text-xs transition-colors" style="font-family: 'Inter'">op basis van {{ config('reviews.aantal') }} Google reviews</span>
    </a>
    @if($citaat ?? false)
        @include('partials.reviews-citaten', ['licht' => $licht, 'links' => $links, 'class' => 'mt-3'])
    @endif
</div>
