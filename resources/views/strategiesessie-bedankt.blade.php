@extends('layouts.app')

{{-- Bedankpagina na het formulier op /strategiesessie. Meet de conversie (CC wil een eigen adres,
     Colin 8 december 2026) en toont de Google Agenda-afsprakenplanner. --}}

@section('title', 'Kies een moment voor je strategiesessie | Fitness Aannemer')
@section('robots', 'noindex, nofollow')
@section('zonder-slot-cta', '1')

@php
    $paginaCta = ['url' => url('/strategiesessie'), 'footer' => 'Gratis strategiesessie'];
@endphp

@section('kop')
    <div class="bg-[#0B1620]">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 pt-8 sm:pt-10">
            <a href="{{ url('/') }}"><img src="{{ asset('assets/strategiesessie/fa-wordmark.webp') }}" alt="Fitness Aannemer" width="522" height="83" class="block h-6 sm:h-10 w-auto"></a>
        </div>
    </div>
@endsection

@section('content')
<script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
        'event': 'generate_lead',
        'conversion_value': {{ (int) $c['conversiewaarde'] }},
        'conversion_currency': 'EUR',
        'dienst': 'strategiesessie'
    });
    (function fireFbq(pogingen) {
        if (typeof fbq !== 'undefined') {
            fbq('track', 'Lead', {value: {{ (int) $c['conversiewaarde'] }}.00, currency: 'EUR'});
        } else if (pogingen > 0) {
            setTimeout(function () { fireFbq(pogingen - 1); }, 200);
        }
    })(50);
</script>

<div class="bg-[#0B1620] text-white px-4 sm:px-6 pt-10 sm:pt-14 pb-16 sm:pb-24">
    <div class="max-w-[760px] mx-auto">
        <div class="text-center">
            <div class="w-16 h-16 rounded-full bg-[#4ADE80]/15 text-[#4ADE80] flex items-center justify-center mx-auto mb-5"><i class="fa-solid fa-check text-2xl"></i></div>
            <h1 class="text-[30px] sm:text-[42px] leading-[1.12] font-extrabold tracking-[-1px]" style="font-family: 'Inter', sans-serif;">Bedankt, je gegevens zijn binnen</h1>
            @if($c['agenda_url'])
            <p class="mt-4 text-[#B7C5D3] text-base sm:text-lg leading-relaxed">Kies hieronder een moment voor je gratis strategiesessie van 30 minuten. Je ontvangt daarna een bevestiging in je mail.</p>
            @else
            <p class="mt-4 text-[#B7C5D3] text-base sm:text-lg leading-relaxed">We bellen je binnen één werkdag om samen een moment te kiezen voor je gratis strategiesessie.</p>
            @endif
        </div>

        @if($c['agenda_url'])
        <div class="mt-9 bg-white rounded-[18px] overflow-hidden p-2 sm:p-4">
            <iframe src="{{ $c['agenda_url'] }}" title="Kies een moment voor je strategiesessie" class="block w-full h-[900px] border-0"></iframe>
        </div>
        <p class="mt-5 text-center text-[#8FA3B6] text-sm">Lukt het niet om een moment te kiezen? Bel ons op <a href="tel:+31850609981" class="text-[#4FB2EE] hover:underline">(085) 060 - 9981</a>, dan plannen we het samen in.</p>
        @endif
    </div>
</div>
@endsection
