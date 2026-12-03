@extends('layouts.app')

@section('title', $title . ' | Projecten | Fitness Aannemer')
@section('meta_description', $metaDesc)

@section('schema')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Article",
    "headline": "{{ $title }}",
    "description": "{{ $metaDesc }}",
    "url": "{{ url()->current() }}",
    "publisher": {
        "@@type": "Organization",
        "name": "Fitness Aannemer",
        "url": "{{ url('/') }}"
    }
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
        { "@@type": "ListItem", "position": 2, "name": "Projecten", "item": "{{ url('/projecten') }}" },
        { "@@type": "ListItem", "position": 3, "name": "{{ $title }}", "item": "{{ url()->current() }}" }
    ]
}
</script>
@endsection

@section('content')
    <section class="bg-secondary pt-32 lg:pt-40 pb-16 lg:pb-30 relative overflow-hidden">
        <div class="hidden lg:block absolute inset-y-0 right-0 w-1/2">
            @if(str_ends_with($media1, '.mp4'))
                <video data-src="{{ asset($media1) }}" class="lazy-video w-full h-full object-cover" autoplay muted loop playsinline preload="none"></video>
            @elseif(str_starts_with($media1, 'http'))
                <img src="{{ $media1 }}" alt="{{ $title }}" class="w-full h-full object-cover">
            @else
                <img src="{{ asset($media1) }}" alt="{{ $title }}" class="w-full h-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-r from-secondary via-secondary/80 to-transparent"></div>
            <div class="absolute w-[650px] h-[650px] rounded-full border border-white/[0.07] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute w-[400px] h-[400px] rounded-full border border-white/[0.10] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
            <div class="ip-hero-el flex items-center gap-2 mb-6">
                <a href="{{ url('/projecten') }}" class="text-white/40 text-xs font-medium hover:text-white transition" style="font-family: 'Inter'">Projecten</a>
                <i class="fa-solid fa-chevron-right text-white/20 text-[8px]"></i>
                <span class="text-white/70 text-xs font-medium" style="font-family: 'Inter'">{{ $title }}</span>
            </div>
            <div class="max-w-3xl">
                <div class="ip-hero-el flex items-center gap-3 mb-4">
                    <span class="inline-block bg-primary/20 text-primary text-[10px] font-semibold px-2.5 py-1 rounded-full border border-primary/30">{{ $type }}</span>
                    <span class="text-white/50 text-xs font-semibold" style="font-family: 'Inter'">{{ $size }}</span>
                    <span class="text-white/20 text-xs">&#8226;</span>
                    <span class="text-white/50 text-xs font-semibold" style="font-family: 'Inter'">{{ $location }}</span>
                </div>
                <h1 class="ip-hero-el text-white text-4xl lg:text-6xl font-bold leading-[1]">{!! $heroTitle !!}</h1>
                <p class="ip-hero-el text-white/60 text-sm lg:text-base leading-relaxed max-w-xl my-6 lg:my-8">{{ $heroDesc }}</p>
                <div class="ip-hero-el flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4">
                    <a href="{{ url('/vrijblijvend-adviesgesprek') }}" class="bg-primary hover:bg-primary/90 rounded-full px-6 py-3.5 text-white text-xs font-semibold transition">Vrijblijvend adviesgesprek <i class="fa-solid fa-arrow-right text-xs ml-2"></i></a>
                    <a href="{{ url('/projecten') }}" class="bg-white/10 border border-white/20 rounded-full px-6 py-3.5 text-white text-xs font-semibold hover:bg-white/20 transition">Alle projecten</a>
                </div>
                @include('partials.reviews-badge', ['class' => 'ip-hero-el mt-6', 'links' => true])
            </div>
        </div>
    </section>

    <section class="bg-white py-16 lg:py-32 relative overflow-hidden" id="pd-section1" data-header-light>
        <div class="horizontal-blob w-[700px] h-[700px]" style="background: radial-gradient(circle, rgba(82,171,226,0.2) 0%, rgba(82,171,226,0) 70%); top: -20%; left: -10%; animation: blob-float-1 18s ease-in-out infinite;"></div>
        <div class="horizontal-blob w-[500px] h-[500px]" style="background: radial-gradient(circle, rgba(82,171,226,0.15) 0%, rgba(82,171,226,0) 70%); top: 40%; right: -10%; animation: blob-float-2 22s ease-in-out infinite;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="ip-block-text">
                    <span class="inline-block text-primary text-xs font-semibold uppercase tracking-widest mb-6">{{ $introLabel }}</span>
                    <h2 class="text-secondary text-3xl lg:text-5xl font-bold leading-[1.05] mb-6 lg:mb-8">{!! $introTitle !!}</h2>
                    <p class="text-secondary/50 text-sm leading-relaxed mb-4">{{ $introP1 }}</p>
                    <p class="text-secondary/50 text-sm leading-relaxed mb-8">{{ $introP2 }}</p>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4">
                        <a href="{{ url('/vrijblijvend-adviesgesprek') }}" class="bg-primary hover:bg-primary/90 rounded-full px-6 py-3.5 text-white text-xs font-semibold transition">Vrijblijvend adviesgesprek <i class="fa-solid fa-arrow-right text-xs ml-2"></i></a>
                        <a href="{{ url('/projecten') }}" class="bg-secondary/10 border border-secondary/20 rounded-full px-6 py-3.5 text-secondary text-xs font-semibold hover:bg-secondary/20 transition">Alle projecten</a>
                    </div>
                </div>
                <div class="ip-block-media rounded-3xl aspect-[4/3] overflow-hidden">
                    @if(str_ends_with($media1, '.mp4'))
                        <video data-src="{{ asset($media1) }}" class="lazy-video w-full h-full object-cover" autoplay muted loop playsinline preload="none"></video>
                    @elseif(str_starts_with($media1, 'http'))
                        <img src="{{ $media1 }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                    @else
                        <img src="{{ asset($media1) }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="bg-secondary py-16 lg:py-32 overflow-hidden" id="pd-section2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="ip-block-media rounded-3xl aspect-[4/3] overflow-hidden">
                    @if(str_ends_with($mediaMid, '.mp4'))
                        <video data-src="{{ asset($mediaMid) }}" class="lazy-video w-full h-full object-cover" autoplay muted loop playsinline preload="none"></video>
                    @elseif(str_starts_with($mediaMid, 'http'))
                        <img src="{{ $mediaMid }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                    @else
                        <img src="{{ asset($mediaMid) }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                    @endif
                </div>
                <div class="ip-block-text">
                    <span class="inline-block text-primary text-xs font-semibold uppercase tracking-widest mb-6">{{ $midLabel }}</span>
                    <h2 class="text-white text-3xl lg:text-5xl font-bold leading-[1.05] mb-6 lg:mb-8">{!! $midTitle !!}</h2>
                    <p class="text-white/50 text-sm leading-relaxed mb-4">{{ $midP1 }}</p>
                    <p class="text-white/50 text-sm leading-relaxed mb-8">{{ $midP2 }}</p>

                    <div class="flex flex-wrap gap-3 mb-6">
                        <div class="bg-white/[0.06] rounded-xl px-4 py-3">
                            <p class="text-white/30 text-[10px] uppercase tracking-wider font-semibold mb-1">Type</p>
                            <p class="text-white text-sm font-bold" style="font-family: 'Inter'">{{ $type }}</p>
                        </div>
                        <div class="bg-white/[0.06] rounded-xl px-4 py-3">
                            <p class="text-white/30 text-[10px] uppercase tracking-wider font-semibold mb-1">Oppervlakte</p>
                            <p class="text-white text-sm font-bold" style="font-family: 'Inter'">{{ $size }}</p>
                        </div>
                        <div class="bg-white/[0.06] rounded-xl px-4 py-3">
                            <p class="text-white/30 text-[10px] uppercase tracking-wider font-semibold mb-1">Locatie</p>
                            <p class="text-white text-sm font-bold" style="font-family: 'Inter'">{{ $location }}</p>
                        </div>
                    </div>

                    @if(!empty($merken))
                    <div class="flex flex-wrap gap-2">
                        @foreach($merken as $merk)
                            @if($merkUrl = \App\Support\Merken::urlVoor($merk))
                            <a href="{{ $merkUrl }}" class="inline-block bg-primary/10 hover:bg-primary/20 text-primary text-[10px] font-semibold px-2.5 py-1 rounded-full border border-primary/20 transition-colors">{{ $merk }}</a>
                            @else
                            <span class="inline-block bg-primary/10 text-primary text-[10px] font-semibold px-2.5 py-1 rounded-full border border-primary/20">{{ $merk }}</span>
                            @endif
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if(empty($review))
        @include('partials.reviews-band')
    @endif

    <section class="bg-white py-16 lg:py-32 relative overflow-hidden" id="pd-section3" data-header-light>
        <div class="horizontal-blob w-[600px] h-[600px]" style="background: radial-gradient(circle, rgba(82,171,226,0.18) 0%, rgba(82,171,226,0) 70%); top: -15%; right: -5%; animation: blob-float-3 15s ease-in-out infinite;"></div>
        <div class="horizontal-blob w-[500px] h-[500px]" style="background: radial-gradient(circle, rgba(82,171,226,0.15) 0%, rgba(82,171,226,0) 70%); bottom: -20%; left: -8%; animation: blob-float-1 20s ease-in-out infinite;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="ip-block-text">
                    <span class="inline-block text-primary text-xs font-semibold uppercase tracking-widest mb-6">{{ $section3Label }}</span>
                    <h2 class="text-secondary text-3xl lg:text-5xl font-bold leading-[1.05] mb-6 lg:mb-8">{!! $section3Title !!}</h2>
                    <p class="text-secondary/50 text-sm leading-relaxed mb-4">{{ $section3P1 }}</p>
                    <p class="text-secondary/50 text-sm leading-relaxed mb-8">{{ $section3P2 }}</p>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4">
                        <a href="{{ url('/vrijblijvend-adviesgesprek') }}" class="bg-primary hover:bg-primary/90 rounded-full px-6 py-3.5 text-white text-xs font-semibold transition">Vrijblijvend adviesgesprek <i class="fa-solid fa-arrow-right text-xs ml-2"></i></a>
                        <a href="{{ url('/projecten') }}" class="bg-secondary/10 border border-secondary/20 rounded-full px-6 py-3.5 text-secondary text-xs font-semibold hover:bg-secondary/20 transition">Alle projecten</a>
                    </div>
                </div>
                <div class="ip-block-media rounded-3xl aspect-[4/3] overflow-hidden">
                    @if(str_ends_with($media3, '.mp4'))
                        <video data-src="{{ asset($media3) }}" class="lazy-video w-full h-full object-cover" autoplay muted loop playsinline preload="none"></video>
                    @elseif(str_starts_with($media3, 'http'))
                        <img src="{{ $media3 }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                    @else
                        <img src="{{ asset($media3) }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if(!empty($extraSections))
        @foreach($extraSections as $i => $es)
            @php $isDark = $i % 2 === 0; @endphp
            <section class="{{ $isDark ? 'bg-secondary' : 'bg-white relative overflow-hidden' }} py-16 lg:py-32" id="pd-section{{ $i + 4 }}" @if(!$isDark) data-header-light @endif>
                @if(!$isDark)
                    <div class="horizontal-blob w-[600px] h-[600px]" style="background: radial-gradient(circle, rgba(82,171,226,0.18) 0%, rgba(82,171,226,0) 70%); top: -15%; {{ $i % 4 === 1 ? 'right' : 'left' }}: -5%; animation: blob-float-{{ ($i % 3) + 1 }} {{ 15 + $i * 2 }}s ease-in-out infinite;"></div>
                @endif
                <div class="max-w-7xl mx-auto px-4 sm:px-6 {{ !$isDark ? 'relative' : '' }}">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                        @if($isDark)
                            @if(!empty($es['media']))
                            <div class="ip-block-media rounded-3xl aspect-[4/3] overflow-hidden">
                                @if(str_ends_with($es['media'], '.mp4'))
                                    <video data-src="{{ asset($es['media']) }}" class="lazy-video w-full h-full object-cover" autoplay muted loop playsinline preload="none"></video>
                                @elseif(str_starts_with($es['media'], 'http'))
                                    <img src="{{ $es['media'] }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <img src="{{ asset($es['media']) }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                                @endif
                            </div>
                            @endif
                            <div class="ip-block-text">
                                <span class="inline-block text-primary text-xs font-semibold uppercase tracking-widest mb-6">{{ $es['label'] }}</span>
                                <h2 class="text-white text-3xl lg:text-5xl font-bold leading-[1.05] mb-6 lg:mb-8">{!! $es['title'] !!}</h2>
                                @foreach($es['paragraphs'] as $pi => $p)
                                    <p class="text-white/50 text-sm leading-relaxed {{ $pi < count($es['paragraphs']) - 1 ? 'mb-4' : 'mb-8' }}">{{ $p }}</p>
                                @endforeach
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4">
                                    <a href="{{ url('/vrijblijvend-adviesgesprek') }}" class="bg-primary hover:bg-primary/90 rounded-full px-6 py-3.5 text-white text-xs font-semibold transition">Vrijblijvend adviesgesprek <i class="fa-solid fa-arrow-right text-xs ml-2"></i></a>
                                    <a href="{{ url('/projecten') }}" class="bg-white/10 border border-white/20 rounded-full px-6 py-3.5 text-white text-xs font-semibold hover:bg-white/20 transition">Alle projecten</a>
                                </div>
                            </div>
                        @else
                            <div class="ip-block-text">
                                <span class="inline-block text-primary text-xs font-semibold uppercase tracking-widest mb-6">{{ $es['label'] }}</span>
                                <h2 class="text-secondary text-3xl lg:text-5xl font-bold leading-[1.05] mb-6 lg:mb-8">{!! $es['title'] !!}</h2>
                                @foreach($es['paragraphs'] as $pi => $p)
                                    <p class="text-secondary/50 text-sm leading-relaxed {{ $pi < count($es['paragraphs']) - 1 ? 'mb-4' : 'mb-8' }}">{{ $p }}</p>
                                @endforeach
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4">
                                    <a href="{{ url('/vrijblijvend-adviesgesprek') }}" class="bg-primary hover:bg-primary/90 rounded-full px-6 py-3.5 text-white text-xs font-semibold transition">Vrijblijvend adviesgesprek <i class="fa-solid fa-arrow-right text-xs ml-2"></i></a>
                                    <a href="{{ url('/projecten') }}" class="bg-secondary/10 border border-secondary/20 rounded-full px-6 py-3.5 text-secondary text-xs font-semibold hover:bg-secondary/20 transition">Alle projecten</a>
                                </div>
                            </div>
                            @if(!empty($es['media']))
                            <div class="ip-block-media rounded-3xl aspect-[4/3] overflow-hidden">
                                @if(str_ends_with($es['media'], '.mp4'))
                                    <video data-src="{{ asset($es['media']) }}" class="lazy-video w-full h-full object-cover" autoplay muted loop playsinline preload="none"></video>
                                @elseif(str_starts_with($es['media'], 'http'))
                                    <img src="{{ $es['media'] }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <img src="{{ asset($es['media']) }}" alt="{{ $title }}" class="w-full h-full object-cover" loading="lazy">
                                @endif
                            </div>
                            @endif
                        @endif
                    </div>
                </div>
            </section>
        @endforeach
    @endif

    @if(!empty($review))
    @php $heeftVideo = !empty($review['video']); @endphp
    <section class="bg-secondary py-16 lg:py-28 border-t border-b border-white/[0.06]" id="pd-review">
        <div class="{{ $heeftVideo ? 'max-w-6xl grid grid-cols-1 lg:grid-cols-[auto_1fr] gap-10 lg:gap-16 items-center' : 'max-w-4xl text-center' }} mx-auto px-4 sm:px-6">
            @if($heeftVideo)
            <div class="ip-fade flex justify-center">
                {{-- Met geluid en bediening: de klant vertelt het zelf. Laadt pas bij afspelen. --}}
                <video src="{{ asset($review['video']) }}" poster="{{ asset($review['poster']) }}" controls playsinline preload="none" class="w-full max-w-[320px] aspect-[9/16] rounded-3xl bg-black border border-white/[0.08] shadow-2xl" aria-label="Videotestimonial van {{ $review['name'] }}"></video>
            </div>
            @endif
            <div class="{{ $heeftVideo ? 'text-center lg:text-left' : '' }}">
                <span class="ip-fade inline-block text-primary text-xs font-semibold uppercase tracking-widest mb-6">De klant aan het woord</span>
                <div class="ip-fade mb-6"><i class="fa-solid fa-quote-left text-primary/60 text-3xl"></i></div>
                <blockquote class="ip-fade text-white {{ $heeftVideo ? 'text-base lg:text-xl' : 'text-lg lg:text-2xl' }} font-semibold leading-relaxed mb-8">{{ $review['quote'] }}</blockquote>
                <p class="ip-fade text-white text-sm font-bold" style="font-family: 'Inter'">{{ $review['name'] }}</p>
                @if(!empty($review['role']))
                <p class="ip-fade text-white/40 text-xs mt-1" style="font-family: 'Inter'">{{ $review['role'] }}</p>
                @endif
            </div>
        </div>
    </section>
    @endif

@endsection
