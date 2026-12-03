{{-- Reviewstrook voor halverwege een pagina: groot citaat met de score eronder. Optie: licht. --}}
@php $licht = $licht ?? false; @endphp
<section class="{{ $licht ? 'bg-white border-secondary/[0.06]' : 'bg-secondary border-white/[0.06]' }} border-t py-14 lg:py-20" @if($licht) data-header-light @endif>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
        <span class="inline-block text-primary text-xs font-semibold uppercase tracking-widest mb-6">Wat klanten zeggen</span>
        @include('partials.reviews-citaten', ['licht' => $licht, 'groot' => true])
        @include('partials.reviews-badge', ['licht' => $licht, 'class' => 'mt-8'])
    </div>
</section>
