@extends('layouts.app')

{{-- Landingspagina gratis strategiesessie, naar de mockup van Colin (december 2026).
     Instellingen (vrije plekken, budgetgrens, agenda-link, video) staan in config/strategiesessie.php. --}}

@section('title', 'Gratis strategiesessie voor jouw gym | Fitness Aannemer')
@section('meta_description', 'Plan een gratis strategiesessie van 30 minuten: we rekenen je begroting, break-even en terugverdientijd door voor jouw nieuwe of verbouwde gym.')
{{-- Bedoeld voor advertenties en doorverwijzing; de vaste adviesgesprekpagina blijft de pagina voor Google. --}}
@section('robots', 'noindex, follow')
{{-- Bezoekers uit advertenties moeten op de pagina blijven (feedback CC, 10 december 2026). --}}
@section('zonder-slot-cta', '1')
@section('zonder-footer', '1')

@php
    $paginaCta = [
        'url' => '#aanvragen',
        'tekst' => 'Plan je gratis strategiesessie',
        'zin' => 'Plan een gratis strategiesessie en ontdek wat wij voor jouw gym kunnen betekenen.',
        'footer' => 'Gratis strategiesessie',
    ];
    $schaarste = $vrij <= 0
        ? 'Deze maand zijn alle plekken bezet · Plan nu voor volgende maand'
        : 'Deze maand nog maar ' . ($vrij === 1 ? '1 plek' : $vrij . ' plekken') . ' vrij';
    $knop = 'inline-block bg-[#4ADE80] hover:bg-[#6EE7A0] text-[#052E16] font-bold rounded-xl shadow-[0_8px_24px_rgba(74,222,128,0.30)] transition-colors';

    $reviewsUitgeschreven = [
        ['tekst' => 'Zeer fijne samenwerking met De Fitness Aannemer! Timo luistert goed naar je wensen, denkt actief mee en komt met goede ideeën. Van het eerste plan tot aan de uitvoering wordt alles geregeld. Ook wanneer zaken anders lopen dan verwacht, blijven ze flexibel en zoeken ze naar oplossingen. … Een aanrader!', 'naam' => 'Jorald van Werven', 'rol' => 'Samson PT, Nijkerk · Google-review'],
        ['tekst' => 'Na het langskomen op locatie, het opstellen van een heldere offerte en het leveren van het materiaal is mijn nieuwe ruimte geworden zoals ik van tevoren hoopte. … Als je op zoek bent naar een partij die hun afspraken nakomt en goed werk aflevert dan moet je bij Fitnessaannemer zijn!', 'naam' => 'Marc Middelkoop', 'rol' => 'Google-review'],
        ['tekst' => 'Fijne samenwerking en topservice voor een bijzonder project. Veel kennis van vloerlayouts en het technisch uitwerken van verschillende trainingszones. Van routing en positionering tot technische tekeningen en de levering van de juiste sportvloeren: het wordt professioneel en met oog voor detail opgepakt.', 'naam' => 'Lars Tegelaars, CEO MANA', 'rol' => 'Google-review'],
    ];

    $voor = ['Je weet niet of je begroting klopt', 'Geen idee of de ledengroei haalbaar is', 'Gokken wanneer je je break-even punt bereikt', 'Je weet niet zeker wanneer je je gym hebt terugverdiend', 'Je hoopt dat je concept haalbaar is'];
    $na = ['Je weet of je begroting realistisch is', 'Je hebt een strategie om je ledengroei te verzekeren', 'Je weet precies wanneer je break-even bereikt en wat je daarvoor elke maand moet doen', 'Je weet wanneer je de investering hebt terugverdiend, in een optimistisch én conservatief scenario', 'Je weet wat je moet doen om je concept haalbaar te maken'];

    $projecten = [
        ['img' => 'krachtfabriek.webp', 'alt' => 'De Krachtfabriek in Huissen', 'cijfer' => 'Maand 6', 'label' => 'Break-even', 'naam' => 'De Krachtfabriek · Huissen', 'tekst' => 'Casco omgebouwd tot volwaardige gym. Inmiddels ruim 600 leden.'],
        ['img' => 'axon.webp', 'alt' => 'Ontvangst van AXON Healthclub in Maasbracht', 'cijfer' => '200+', 'label' => 'Aanmeldingen vóór opening', 'naam' => 'AXON · Maasbracht', 'tekst' => '1.200 m² wordt turnkey opgeleverd.'],
        ['img' => 'pleizier.webp', 'alt' => 'Gerenoveerde cardiozone van Sportcentrum Pleizier', 'cijfer' => '760 m²', 'label' => 'Verbouwd, gym bleef open', 'naam' => 'Sportcentrum Pleizier · Amsterdam', 'tekst' => 'Complete renovatie van gym en lounge zonder sluiting.'],
    ];

    $fases = [
        ['nr' => '01', 'titel' => 'Locatie, schets en businesscase', 'sub' => 'Raming ±10%', 'donker' => false],
        ['nr' => '02', 'titel' => 'Voorlopig ontwerp', 'sub' => 'Complete offerte', 'donker' => false],
        ['nr' => '03', 'titel' => 'Definitief ontwerp', 'sub' => 'Vaste prijs', 'donker' => false],
        ['nr' => '04', 'titel' => 'Werkvoorbereiding', 'sub' => 'Bestellen en plannen', 'donker' => true],
        ['nr' => '05', 'titel' => 'Realisatie', 'sub' => 'Bouw en oplevering', 'donker' => true],
    ];
    // Planning in weken: [label, van kolom, tot kolom, kleur]. Kolom 2 is week 0.
    $planning = [
        ['Fase 1', 2, 6, 'bg-[#2B9BE0]'],
        ['Fase 2 + 3', 6, 12, 'bg-[#2B9BE0]'],
        ['Werkvoorbereiding', 12, 15, 'bg-[#0B1620]'],
        ['Levertijd apparatuur', 12, 28, 'bg-[#B7C5D3]'],
        ['Bouw', 20, 28, 'bg-[#0B1620]'],
        ['Opening', 28, 29, 'bg-[#2ED39A]'],
    ];

    $testimonials = [
        ['video' => 'assets/projecten/samson-pt-nijkerk/samson-testimonial.mp4', 'poster' => 'assets/projecten/samson-pt-nijkerk/samson-testimonial.webp', 'naam' => 'Jorald van Werven', 'bedrijf' => 'Samson PT · Nijkerk'],
        ['video' => 'assets/strategiesessie/dekloek-testimonial.mp4', 'poster' => 'assets/strategiesessie/dekloek-testimonial.webp', 'naam' => 'Wim van Gelderen', 'bedrijf' => 'De Kloek · Middenbeemster'],
        ['video' => 'assets/strategiesessie/roxzone-testimonial.mp4', 'poster' => 'assets/strategiesessie/roxzone-testimonial.webp', 'naam' => 'Martijn van den Broek', 'bedrijf' => 'Roxzone · Chaam'],
    ];

    $team = [
        ['img' => 'assets/team/stijn.webp', 'naam' => 'Stijn', 'rol' => 'Strategie, concept en marketing', 'tekst' => 'Denkt mee over je concept en je businesscase, vanaf het eerste gesprek.', 'pos' => 'object-[50%_20%]'],
        ['img' => 'assets/team/cacharel.webp', 'naam' => 'Cacharel', 'rol' => 'Ontwerp', 'tekst' => 'Vertaalt jouw idee naar een ontwerp.', 'pos' => 'object-[50%_25%]'],
        ['img' => 'assets/strategiesessie/timo.webp', 'naam' => 'Timo', 'rol' => 'Projectmanager', 'tekst' => 'Begeleidt jouw project van start tot oplevering.', 'pos' => 'object-[50%_25%]'],
    ];

    $cijfers = [
        ['cijfer' => '42', 'label' => 'Gerealiseerde trajecten', 'tekst' => 'In de hele Benelux. Van boutique studio tot grote club.'],
        ['cijfer' => '3–5 jr', 'label' => 'Terugverdientijd', 'tekst' => 'Onze maatstaf voor een gezonde businesscase.'],
        ['cijfer' => '18+', 'label' => 'Apparatuurmerken', 'tekst' => 'We kiezen wat past bij jouw doelgroep en jouw ruimte.'],
        ['cijfer' => '800K+', 'label' => 'Weergaven per maand', 'tekst' => 'Ons bereik zetten we in voor de presale van jouw gym.'],
    ];

    $bouwen = [
        ['naam' => 'De Krachtfabriek · Huissen', 'bestand' => 'bouwen-krachtfabriek'],
        ['naam' => 'MANA SPC · Eindhoven', 'bestand' => 'bouwen-mana'],
        ['naam' => 'AXON · Maasbracht', 'bestand' => 'bouwen-axon'],
    ];

    $concepten = ['Commerciële sportschool', 'Open gym', 'PT-studio', 'Hyrox-studio', 'Pilates', 'Boutique studio', 'Bootcamp en small group training', 'CrossFit box', 'Boks- en kickboksgym', 'Yoga studio', 'Spinning en cycle studio', '24/7 gym', 'Ladies only gym', 'Krachtsport en powerlifting', 'Recovery en wellness', 'Fysiotherapie met trainingszaal', 'Bedrijfsgym', 'Hotelgym', 'Sportcentrum', 'Private gym', 'En nog veel meer'];

    $faq = [
        ['Hoe verloopt het traject van ontwerp tot oplevering?', 'We starten met een gratis strategiesessie of locatiebezoek. Daarna volgen ontwerp en 3D-visualisatie, stellen we de apparatuur samen en voeren we de regie over de bouw. Tot slot verzorgen we de volledige levering, installatie en oplevering. Een aanspreekpunt voor het hele traject.'],
        ['Zijn jullie gebonden aan een specifiek merk?', 'Nee. Wij zijn officieel dealer van 18 merken en bewust onafhankelijk. We adviseren wat past bij jouw doelgroep, budget en verdienmodel. Van Matrix en Life Fitness tot Eleiko en Concept2.'],
        ['Werken jullie ook buiten Nederland?', 'Ja. We zijn actief in de hele Benelux. Ook internationale projecten zijn bespreekbaar, afhankelijk van omvang en planning.'],
        ['Kan ik apparatuur bij jullie leasen of financieren?', 'Ja. Zowel apparatuur als interieur kun je bij ons leasen of financieren, met flexibele looptijden en persoonlijk advies. In de strategiesessie rekenen we door welke opzet bij jouw situatie past en wij leveren alle cijfers aan voor je accountant.'],
        ['Regelen jullie ook de bouw?', 'Ja. Voor elk project stellen wij een bouwteam samen en voeren wij de volledige regie: van wanden en vloeren tot schilderwerk en afwerking. Jij hebt een aanspreekpunt en een planning. Heb je zelf al een schilder of installateur? Die schuift gewoon aan in ons bouwteam, onder onze regie.'],
        ['Hoe lang duurt een compleet project?', 'Gemiddeld 5 tot 7 maanden van fase 1 tot oplevering. De bouw zelf duurt 6 tot 8 weken. Bij een harde deadline kan het sneller; die planning maken we samen. Wacht je nog op een pand of vergunning? Dan maken we in die tijd het ontwerp en de businesscase al rond, zodat we direct door kunnen zodra het pand rond is. In de strategiesessie krijg je een concrete planning voor jouw project.'],
        ['Wat kost het inrichten van een sportschool?', 'Dat hangt af van drie factoren: het aantal vierkante meters, de apparatuurkeuze en het afwerkingsniveau. Een compacte PT-studio vraagt een andere investering dan een commerciële club van 1.000 m². Daarom werken we niet met standaardprijzen, maar met een budgetindicatie op maat. In een gratis strategiesessie rekenen we jouw plan door en weet je binnen twee weken waar je aan toe bent.'],
    ];
@endphp

@section('kop')
    {{-- Schaarstebalk --}}
    <div class="bg-[#2B9BE0] text-[#06121B] text-center px-5 py-3 text-sm sm:text-[15px] font-semibold">
        We nemen maar {{ $c['trajecten_per_maand'] }} nieuwe ontwerptrajecten per maand aan · {{ $schaarste }}
    </div>
@endsection

@section('content')
<style>
    .lp-strategie h1, .lp-strategie h2, .lp-strategie h3 { font-family: 'Inter', sans-serif; }
    .lp-strategie details summary { list-style: none; }
    .lp-strategie details summary::-webkit-details-marker { display: none; }
    .lp-strategie .faq-icoon::before { content: "+"; }
    .lp-strategie details[open] .faq-icoon::before { content: "−"; }
    .lp-strategie .ss-stap.is-actief { color: #1A73E8; font-weight: 600; }
    .lp-huur { background: repeating-linear-gradient(135deg, #3A2E14 0 6px, #2A2210 6px 12px); border: 1px solid #E5A93A; }
</style>

<div class="lp-strategie bg-[#0B1620] text-white">

    {{-- Hero --}}
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 pt-8 sm:pt-10 pb-16 sm:pb-20">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <img src="{{ asset('assets/strategiesessie/fa-wordmark.webp') }}" alt="Fitness Aannemer" width="522" height="83" class="block h-6 sm:h-10 w-auto">
            <a href="#aanvragen" class="{{ $knop }} !rounded-[10px] px-3 sm:px-[22px] py-2.5 sm:py-3 text-[13px] sm:text-[15px]">Plan je strategiesessie</a>
        </div>

        <div class="text-center mt-12 sm:mt-16">
            <h1 class="mx-auto max-w-[1000px] text-[34px] sm:text-5xl lg:text-[58px] leading-[1.1] font-extrabold tracking-[-1px] lg:tracking-[-1.5px]">
                <span class="text-[#2B9BE0]">Ondernemers met {{ $c['budgetgrens_kort'] }}+ budget:</span><br>Gym (ver)bouwen die je terugverdient binnen 3 tot 5 jaar?
            </h1>
            <p class="mt-5 sm:mt-6 text-lg sm:text-[22px] font-semibold text-[#DCE5EE]">Deze video is voor jou:</p>
        </div>

        {{-- Video: de YouTube-speler laadt pas na een klik --}}
        <div class="relative mx-auto mt-6 w-full max-w-[960px] aspect-video rounded-[20px] overflow-hidden bg-[#13212D] border border-[#24364A]">
            <button type="button" class="yt-facade group absolute inset-0 w-full h-full cursor-pointer" data-youtube-id="{{ $c['vsl_youtube_id'] }}" aria-label="Speel de video over de strategiesessie af">
                <img src="{{ asset('assets/strategiesessie/vsl.webp') }}" alt="" width="1280" height="720" class="absolute inset-0 w-full h-full object-cover">
                <span class="absolute inset-0 flex items-center justify-center">
                    <span class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-[#4ADE80] text-[#052E16] flex items-center justify-center shadow-[0_8px_32px_rgba(0,0,0,0.45)] group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-play text-2xl sm:text-3xl ml-1"></i>
                    </span>
                </span>
            </button>
        </div>

        <div class="text-center mt-9">
            <a href="#aanvragen" class="{{ $knop }} px-7 sm:px-9 py-4 sm:py-[18px] text-base sm:text-lg">Plan je gratis strategiesessie</a>
            <p class="mt-3.5 text-[#B7C5D3] text-sm">Voor projecten vanaf {{ $c['budgetgrens'] }} · De sessie bepaalt of jij een van de {{ $c['trajecten_per_maand'] }} trajecten van deze maand wordt</p>
        </div>

        <div class="flex flex-wrap justify-center gap-3.5 mt-7">
            <button type="button" data-reviews-open aria-haspopup="dialog" class="bg-[#13212D] border border-[#3A5168] hover:border-[#4FB2EE] rounded-[14px] px-6 py-3.5 text-center text-white cursor-pointer transition-colors">
                <div class="text-lg font-bold"><span class="text-[#F5B301] tracking-[2px]" aria-hidden="true">★★★★★</span>  5,0 Google-score</div>
                <div class="text-[#B7C5D3] text-sm mt-1">uit 35 reviews van klanten · <span class="underline underline-offset-2">lees ze hier</span></div>
            </button>
            <div class="bg-[#13212D] border border-[#3A5168] rounded-[14px] px-6 py-3.5 text-center">
                <div class="text-lg font-bold">42 gerealiseerde trajecten</div>
                <div class="text-[#B7C5D3] text-sm mt-1">van boutique studio tot grote club</div>
            </div>
        </div>
    </section>

    {{-- Uitgeschreven reviews --}}
    <section class="bg-[#13314A] px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1200px] mx-auto">
            <p class="text-[#8FD0F7] text-[13px] font-bold tracking-[3px] uppercase">Wat klanten zeggen</p>
            <h2 class="mt-3 text-[32px] sm:text-[42px] leading-[1.15] font-extrabold tracking-[-1px]">5,0 uit 35 Google-reviews</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-[18px] mt-9">
                @foreach($reviewsUitgeschreven as $r)
                <figure class="m-0 bg-[#0B1620] border border-[#2B5374] rounded-2xl p-[26px] flex flex-col">
                    <div class="text-[#F5B301] tracking-[2px]" aria-label="5 sterren">★★★★★</div>
                    <blockquote class="mt-3.5 text-[#DCE5EE] text-base leading-[1.65] grow">"{{ $r['tekst'] }}"</blockquote>
                    <figcaption class="mt-[18px] font-bold text-[15px]">{{ $r['naam'] }}<div class="text-[#A9BCCD] text-[13px] font-normal mt-0.5">{{ $r['rol'] }}</div></figcaption>
                </figure>
                @endforeach
            </div>
            <div class="mt-8 text-center">
                <button type="button" data-reviews-open aria-haspopup="dialog" class="inline-flex items-center gap-2 border border-[#8FD0F7]/50 hover:border-[#8FD0F7] text-white font-bold text-[15px] rounded-full px-6 py-3 cursor-pointer transition-colors">Lees meer reviews <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></button>
            </div>
        </div>
    </section>

    {{-- Wat de sessie oplevert --}}
    <section class="bg-[#0F1C27] px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1100px] mx-auto">
            <h2 class="mx-auto max-w-[820px] text-center text-[32px] sm:text-[46px] leading-[1.12] font-extrabold tracking-[-1px]">Wat de gratis strategiesessie van 30 minuten <span class="text-[#2B9BE0]">je oplevert</span></h2>
            <div class="flex flex-col lg:flex-row items-center gap-5 mt-12">
                <div class="w-full lg:flex-1 bg-[#13212D] border border-[#24364A] rounded-[20px] px-6 sm:px-[30px] py-7">
                    <h3 class="text-[22px] font-extrabold pb-3.5 mb-1.5 border-b border-[#24364A]">Huidige situatie</h3>
                    <ul>
                        @foreach($voor as $regel)
                        <li class="flex gap-3.5 items-center py-4 text-base font-semibold leading-[1.45] {{ $loop->last ? '' : 'border-b border-[#24364A]' }}">
                            <span aria-hidden="true" class="shrink-0 w-[26px] h-[26px] rounded-full bg-[#24364A] text-[#8FA3B6] flex items-center justify-center text-[13px] font-bold">✕</span><span>{{ $regel }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="shrink-0 w-[52px] h-[52px] rounded-full bg-white text-[#0B1620] flex items-center justify-center font-extrabold" aria-hidden="true">VS</div>
                <div class="w-full lg:flex-1 bg-[#13212D] border-2 border-[#2B9BE0] rounded-[20px] px-6 sm:px-[30px] py-7 shadow-[0_16px_48px_rgba(43,155,224,0.18)]">
                    <h3 class="text-[22px] font-extrabold pb-3.5 mb-1.5 border-b border-[#24364A]">Na de strategiesessie</h3>
                    <ul>
                        @foreach($na as $regel)
                        <li class="flex gap-3.5 items-center py-4 text-base font-semibold leading-[1.45] {{ $loop->last ? '' : 'border-b border-[#24364A]' }}">
                            <span aria-hidden="true" class="shrink-0 w-[26px] h-[26px] rounded-full bg-[#2B9BE0] text-[#06121B] flex items-center justify-center text-sm font-extrabold">✓</span><span>{{ $regel }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="text-center mt-10">
                <a href="#aanvragen" class="{{ $knop }} px-7 sm:px-9 py-4 sm:py-[18px] text-base sm:text-lg">Plan je gratis strategiesessie</a>
            </div>
        </div>
    </section>

    {{-- Projecten --}}
    <section class="px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1200px] mx-auto">
            <h2 class="text-[32px] sm:text-[42px] leading-[1.15] font-extrabold tracking-[-1px]">Wat er gebeurt als we onze werkwijze gebruiken:</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-[18px] mt-10">
                @foreach($projecten as $p)
                <div class="bg-[#13212D] border border-[#24364A] rounded-[18px] overflow-hidden">
                    <img src="{{ asset('assets/strategiesessie/' . $p['img']) }}" alt="{{ $p['alt'] }}" loading="lazy" class="block w-full aspect-[16/10] object-cover">
                    <div class="p-[22px]">
                        <div class="text-[#2B9BE0] text-[30px] font-extrabold">{{ $p['cijfer'] }}</div>
                        <div class="text-xs tracking-[2px] text-[#B7C5D3] font-semibold uppercase">{{ $p['label'] }}</div>
                        <div class="font-bold text-lg mt-3.5">{{ $p['naam'] }}</div>
                        <div class="text-[#B7C5D3] text-[15px] mt-1.5 leading-normal">{{ $p['tekst'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Vijf fases --}}
    <section class="bg-[#F2F6FA] text-[#0B1620] px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1100px] mx-auto">
            <p class="text-[#1F86C6] text-[13px] font-bold tracking-[3px] uppercase">Hoe wij werken</p>
            <h2 class="mt-3 text-[32px] sm:text-[46px] leading-[1.12] font-extrabold tracking-[-1px]">In vijf fases van idee naar <span class="text-[#1F86C6]">open deur.</span></h2>
            <div class="relative grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6 mt-12">
                <div aria-hidden="true" class="hidden lg:block absolute left-[10%] right-[10%] top-[35px] h-1 bg-[#DCE5EE]"></div>
                @foreach($fases as $f)
                <div class="relative flex flex-col items-center text-center gap-3">
                    <div class="w-[72px] h-[72px] rounded-[18px] {{ $f['donker'] ? 'bg-[#0B1620]' : 'bg-[#2B9BE0]' }} text-white flex items-center justify-center text-[26px] font-extrabold">{{ $f['nr'] }}</div>
                    <div class="font-bold text-[17px] leading-[1.3]">{{ $f['titel'] }}</div>
                    <div class="text-[#4A5D6E] text-sm">{{ $f['sub'] }}</div>
                </div>
                @endforeach
            </div>
            <div class="flex flex-wrap gap-10 items-center bg-white border border-[#DCE5EE] rounded-[20px] p-6 sm:p-8 mt-12">
                <div class="flex-[1_1_220px] min-w-0">
                    <div class="text-[60px] font-extrabold leading-none">5–7</div>
                    <div class="text-[#1F86C6] text-[13px] font-bold tracking-[2px] mt-2.5 uppercase">Maanden van fase 1 tot oplevering</div>
                    <p class="mt-3 text-[#4A5D6E] text-[15px] leading-relaxed">Bij een harde deadline kan het sneller. Die planning maken we samen.</p>
                </div>
                {{-- Past op elke breedte (Colin wilde op mobiel niet zijwaarts hoeven scrollen): smallere labelkolom en minder weeklabels. --}}
                <div class="flex-[3_1_560px] min-w-0">
                    <div class="grid grid-cols-[92px_repeat(28,minmax(0,1fr))] sm:grid-cols-[170px_repeat(28,minmax(0,1fr))] gap-y-2.5 items-center" role="img" aria-label="Indicatieve planning: fase 1 week 0 tot 4, fase 2 en 3 week 4 tot 10, werkvoorbereiding vanaf week 10, levertijd apparatuur week 10 tot 26, bouw week 18 tot 26, opening rond week 26.">
                        @foreach($planning as [$label, $van, $tot, $kleur])
                        <div class="col-start-1 text-xs sm:text-[13px] leading-tight font-bold pr-2 sm:pr-3">{{ $label }}</div>
                        <div class="h-[26px] sm:h-[30px] rounded-md sm:rounded-lg {{ $kleur }}" style="grid-column: {{ $van }} / {{ $tot }}"></div>
                        @endforeach
                        <div class="col-start-1"></div>
                        @foreach([0, 4, 8, 12, 16, 20, 24] as $week)
                        <div class="{{ $week % 8 ? 'hidden sm:block' : '' }} text-[11px] text-[#6B7C8C] -ml-2.5 pt-1.5 whitespace-nowrap" style="grid-column: {{ 2 + $week }} / span 2">wk {{ $week }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
            <p class="mt-3.5 text-[#6B7C8C] text-[13px]">Indicatieve planning. De exacte doorlooptijd hangt af van pand, merkkeuze en levertijden.</p>
        </div>
    </section>

    {{-- Wachttijd is ontwerptijd --}}
    <section class="bg-[#0F1C27] px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1100px] mx-auto">
            <p class="text-[#4FB2EE] text-[13px] font-bold tracking-[3px] uppercase">Wachten op een pand of vergunning?</p>
            <h2 class="mt-3 text-[32px] sm:text-[46px] leading-[1.12] font-extrabold tracking-[-1px]">Wachttijd is geen stilstand.<br><span class="text-[#2B9BE0]">Het is ontwerptijd.</span></h2>
            <p class="mt-[18px] text-[17px] leading-[1.65] text-[#B7C5D3] max-w-[780px]">Zodra je pand rond is, betaal je huur. Ben je dan nog niet open, dan kost dat je dubbel. Daarom gebruiken we de tijd waarin je wacht op een pand of vergunning om het ontwerp en de businesscase al rond te maken. Is het pand rond, dan kunnen we direct door.</p>
            <div class="bg-[#13212D] border border-[#24364A] rounded-[20px] p-5 sm:p-8 mt-9">
                {{-- Mobiel: eigen versie die in de schermbreedte past (Colin, 8 december 2026). Kolom 1 is maand 0. --}}
                @php $mBalk = 'min-h-[40px] rounded-md text-white flex items-center justify-center text-center text-[10px] leading-[1.15] font-bold px-0.5 py-1'; @endphp
                <div class="sm:hidden grid grid-cols-[repeat(17,minmax(0,1fr))] gap-y-2 items-stretch" role="img" aria-label="Vergelijking: eerst wachten en dan ontwerpen betekent maanden huur zonder omzet. Met Fitness Aannemer maken we het ontwerp tijdens het wachten, zodat je maanden eerder open bent.">
                    <div class="col-span-full"><div class="font-bold text-[15px] text-[#B7C5D3]">Eerst wachten</div><div class="text-xs text-[#8FA3B6]">ontwerp start pas na het pand</div></div>
                    <div class="{{ $mBalk }} bg-[#2A3C4D]" style="grid-column:1/5">Pand en vergunning</div>
                    <div class="{{ $mBalk }} lp-huur" style="grid-column:5/10">Ontwerp en business&shy;case</div>
                    <div class="{{ $mBalk }} lp-huur" style="grid-column:10/16">Werk&shy;voorbereiding en bouw</div>
                    <div class="{{ $mBalk }} bg-[#5A6E80]" style="grid-column:16/17"><i class="fa-solid fa-door-open"></i></div>
                    <div class="col-span-full mt-4"><div class="font-bold text-[15px]">Fitness Aannemer</div><div class="text-xs text-[#4FB2EE]">wachttijd slim benut</div></div>
                    <div class="{{ $mBalk }} bg-[#2A3C4D]" style="grid-column:1/5">Pand en vergunning</div>
                    <div class="{{ $mBalk }} lp-huur" style="grid-column:5/11">Werk&shy;voorbereiding en bouw</div>
                    <div class="{{ $mBalk }} bg-[#2ED39A] !text-[#06121B]" style="grid-column:11/12"><i class="fa-solid fa-door-open"></i></div>
                    <div class="{{ $mBalk }} bg-[#2B9BE0] !text-[#06121B]" style="grid-column:1/5">Ontwerp en business&shy;case</div>
                    <div class="self-center text-center text-[#2ED39A] text-[11px] leading-tight font-bold" style="grid-column:11/17">◀ maanden eerder open ▶</div>
                    @foreach([0, 4, 8, 12] as $maand)
                    <div class="text-[11px] text-[#8FA3B6] pt-1 whitespace-nowrap" style="grid-column:{{ 1 + $maand }} / span 4">mnd {{ $maand }}</div>
                    @endforeach
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    @php $balk = 'h-[34px] rounded-lg text-white flex items-center justify-center text-xs font-bold whitespace-nowrap overflow-hidden px-1.5'; @endphp
                    <div class="min-w-[720px] grid grid-cols-[190px_repeat(20,minmax(0,1fr))] gap-y-2.5 items-center" role="img" aria-label="Vergelijking: eerst wachten en dan ontwerpen betekent maanden huur zonder omzet. Met Fitness Aannemer maken we het ontwerp tijdens het wachten, zodat je maanden eerder open bent.">
                        <div style="grid-row:1;grid-column:1"><div class="font-bold text-[15px] text-[#B7C5D3]">Eerst wachten</div><div class="text-xs text-[#8FA3B6]">ontwerp start pas na het pand</div></div>
                        <div class="{{ $balk }} bg-[#2A3C4D]" style="grid-row:1;grid-column:2/6">Pand en vergunning</div>
                        <div class="{{ $balk }} lp-huur" style="grid-row:1;grid-column:6/11">Ontwerp en businesscase</div>
                        <div class="{{ $balk }} lp-huur" style="grid-row:1;grid-column:11/17">Werkvoorbereiding en bouw</div>
                        <div class="{{ $balk }} bg-[#5A6E80]" style="grid-row:1;grid-column:17/18">Open</div>
                        <div class="h-6" style="grid-row:2;grid-column:1"></div>
                        <div style="grid-row:3;grid-column:1"><div class="font-bold text-[15px]">Fitness Aannemer</div><div class="text-xs text-[#4FB2EE]">wachttijd slim benut</div></div>
                        <div class="{{ $balk }} bg-[#2A3C4D]" style="grid-row:3;grid-column:2/6">Pand en vergunning</div>
                        <div class="{{ $balk }} lp-huur" style="grid-row:3;grid-column:6/12">Werkvoorbereiding en bouw</div>
                        <div class="{{ $balk }} bg-[#2ED39A] !text-[#06121B]" style="grid-row:3;grid-column:12/13">Open</div>
                        <div class="{{ $balk }} bg-[#2B9BE0] !text-[#06121B]" style="grid-row:4;grid-column:2/6">Ontwerp en businesscase</div>
                        <div class="text-center text-[#2ED39A] text-[13px] font-bold pt-2" style="grid-row:5;grid-column:13/18">◀ maanden eerder open ▶</div>
                        @foreach([0, 2, 4, 6, 8, 10, 12, 14, 16, 18] as $maand)
                        <div class="text-[11px] text-[#8FA3B6] -ml-3 pt-1.5" style="grid-row:6;grid-column:{{ 2 + $maand }} / span 2">mnd {{ $maand }}</div>
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-wrap gap-6 mt-5 text-[13px] text-[#B7C5D3]">
                    <div class="flex items-center gap-2"><span aria-hidden="true" class="w-4 h-3 rounded-[3px] lp-huur"></span>Huur zonder omzet</div>
                    <div class="flex items-center gap-2"><span aria-hidden="true" class="w-4 h-3 rounded-[3px] bg-[#2B9BE0]"></span>Voorwerk tijdens het wachten</div>
                    <div class="sm:hidden flex items-center gap-2"><i class="fa-solid fa-door-open text-[#2ED39A] text-xs w-4 text-center" aria-hidden="true"></i>Open</div>
                </div>
            </div>
            <p class="mt-3.5 text-[#8FA3B6] text-[13px]">Indicatief voorbeeld. De winst hangt af van je pand, vergunningstraject en planning.</p>
        </div>
    </section>

    {{-- Video-testimonials --}}
    <section class="px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1200px] mx-auto">
            <h2 class="text-center text-[32px] sm:text-[46px] leading-[1.12] font-extrabold tracking-[-1px]">Wat ondernemers die je voorgingen <span class="text-[#2B9BE0]">over ons zeggen:</span></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-10 max-w-[420px] sm:max-w-none mx-auto">
                @foreach($testimonials as $t)
                <div class="bg-[#13212D] border border-[#24364A] rounded-[18px] p-3.5">
                    <video src="{{ asset($t['video']) }}" poster="{{ asset($t['poster']) }}" controls preload="none" playsinline class="block w-full aspect-[9/16] object-cover rounded-xl bg-[#0B1620]" aria-label="Videotestimonial van {{ $t['naam'] }}, {{ $t['bedrijf'] }}"></video>
                    <div class="px-1.5 pt-3.5 pb-1">
                        <div class="font-bold text-base">{{ $t['naam'] }}</div>
                        <div class="text-[#B7C5D3] text-[13px] mt-0.5">{{ $t['bedrijf'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Team --}}
    <section class="bg-[#0F1C27] px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1200px] mx-auto">
            <p class="text-[#4FB2EE] text-[13px] font-bold tracking-[3px] uppercase">Over ons</p>
            <h2 class="mt-3 text-[32px] sm:text-[46px] leading-[1.12] font-extrabold tracking-[-1px]">Het team achter <span class="text-[#2B9BE0]">de strategiesessie</span></h2>
            <figure class="relative mt-10">
                <img src="{{ asset('assets/strategiesessie/kantoor.webp') }}" alt="Kantoor van Fitness Aannemer in Eerbeek" loading="lazy" class="block w-full aspect-[4/3] sm:aspect-[21/9] object-cover object-[50%_40%] rounded-[20px]">
                <figcaption class="absolute left-3 right-3 sm:right-auto sm:left-5 bottom-3 sm:bottom-5 bg-[#0B1620] text-white text-sm sm:text-[15px] font-semibold px-4 py-2.5 rounded-[10px]">Hier vindt je strategiesessie plaats: ons kantoor in Eerbeek</figcaption>
            </figure>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-10">
                @foreach($team as $lid)
                <div class="bg-[#13212D] border border-[#24364A] rounded-[18px] overflow-hidden">
                    <img src="{{ asset($lid['img']) }}" alt="{{ $lid['naam'] }} van Fitness Aannemer" loading="lazy" class="block w-full aspect-[4/5] object-cover {{ $lid['pos'] }}">
                    <div class="p-[22px]">
                        <div class="font-extrabold text-xl">{{ $lid['naam'] }}</div>
                        <div class="text-xs tracking-[2px] text-[#4FB2EE] font-bold mt-1 uppercase">{{ $lid['rol'] }}</div>
                        <p class="mt-2.5 text-[#B7C5D3] text-[15px] leading-[1.55]">{{ $lid['tekst'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="flex justify-center mt-9">
                <div class="flex flex-wrap items-center justify-center gap-[18px] bg-[#13212D] border border-[#3A5168] rounded-2xl py-3.5 pl-5 pr-7 text-white">
                    <i class="fa-brands fa-instagram text-2xl" aria-hidden="true"></i>
                    <span class="w-[52px] h-[52px] rounded-full bg-white border-2 border-[#2B9BE0] flex items-center justify-center shrink-0"><img src="{{ asset('assets/strategiesessie/fa-logo.webp') }}" alt="" class="w-[26px] h-auto"></span>
                    <span class="font-bold text-[15px]">@fitnessaannemer.nl</span>
                    <span aria-hidden="true" class="hidden sm:block w-px h-10 bg-[#3A5168]"></span>
                    <span><span class="block text-2xl font-extrabold leading-[1.1]">10,9K</span><span class="block text-[#B7C5D3] text-sm mt-0.5">volgers</span></span>
                    <span aria-hidden="true" class="hidden sm:block w-px h-10 bg-[#3A5168]"></span>
                    <span><span class="block text-2xl font-extrabold leading-[1.1]">18,4 mln</span><span class="block text-[#B7C5D3] text-sm mt-0.5">views</span></span>
                </div>
            </div>
        </div>
    </section>

    {{-- Waarom Fitness Aannemer --}}
    <section class="bg-[#F2F6FA] text-[#0B1620] px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1200px] mx-auto">
            <p class="text-[#1F86C6] text-[13px] font-bold tracking-[3px] uppercase">Waarom Fitness Aannemer</p>
            <h2 class="mt-3 text-[34px] sm:text-[52px] leading-[1.08] font-extrabold tracking-[-1.5px]">Ontwerp, inrichting en bouwregie.<br><span class="text-[#1F86C6]">Onder één dak.</span></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-12">
                @foreach($cijfers as $cf)
                <div class="bg-white border border-[#DCE5EE] rounded-[20px] px-[30px] py-8">
                    <div class="text-[56px] font-extrabold leading-none tracking-[-1.5px]">{{ $cf['cijfer'] }}</div>
                    <div class="mt-5 text-[#1F86C6] text-[13px] font-bold tracking-[3px] uppercase">{{ $cf['label'] }}</div>
                    <p class="mt-3 text-[#4A5D6E] text-base leading-relaxed">{{ $cf['tekst'] }}</p>
                </div>
                @endforeach
            </div>
            <div class="mt-7 bg-[#0B1620] text-[#DCE5EE] rounded-[20px] px-6 sm:px-8 py-7 text-[17px] leading-[1.65]"><strong class="text-white">Nauwe samenwerking met leveranciers.</strong> Per project bepalen we samen met onze leveranciers het beste aanbod. Zij weten wat er speelt en welke korting er gegeven wordt. Samen gaan we voor het beste eindresultaat.</div>
        </div>
    </section>

    {{-- Wat wij bouwen --}}
    <section class="bg-[#0F1C27] px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1200px] mx-auto">
            <h2 class="text-center text-[32px] sm:text-[46px] leading-[1.12] font-extrabold tracking-[-1px]">Wat wij <span class="text-[#2B9BE0]">bouwen</span></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-10 max-w-[420px] sm:max-w-none mx-auto">
                @foreach($bouwen as $b)
                <figure class="m-0 bg-[#13212D] border border-[#24364A] rounded-[18px] p-3.5">
                    <video data-src="{{ asset('assets/strategiesessie/' . $b['bestand'] . '.mp4') }}" poster="{{ asset('assets/strategiesessie/' . $b['bestand'] . '.webp') }}" class="lazy-video block w-full aspect-[9/16] object-cover rounded-xl bg-[#0B1620]" muted loop playsinline preload="none" aria-hidden="true"></video>
                    <figcaption class="px-1.5 pt-3.5 pb-1 font-bold text-base">{{ $b['naam'] }}</figcaption>
                </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Plan je strategiesessie --}}
    <section id="aanvragen" class="bg-[#F2F6FA] text-[#0B1620] px-4 sm:px-6 py-16 sm:py-24 scroll-mt-4">
        <div class="max-w-[1200px] mx-auto flex flex-col lg:flex-row gap-10 lg:gap-14 items-start">
            <div class="w-full lg:flex-1 min-w-0">
                <h2 class="text-[34px] sm:text-[52px] leading-[1.08] font-extrabold tracking-[-1.5px]">Plan jouw <span class="text-[#1F86C6]">strategiesessie</span> in</h2>
                <ul class="mt-8 flex flex-col gap-4">
                    @foreach(['Concept in gedachten', 'Budget ' . $c['budgetgrens_kort'] . '+', 'Pand op het oog'] as $eis)
                    <li class="flex items-center gap-3.5 text-lg sm:text-xl font-bold"><span aria-hidden="true" class="shrink-0 w-[30px] h-[30px] rounded-full bg-[#1F86C6] text-white flex items-center justify-center text-[15px] font-extrabold">✓</span>{{ $eis }}</li>
                    @endforeach
                </ul>
                <p class="mt-10 text-base font-bold text-[#3C4A57]">Wat voor concepten wij hebben begeleid:</p>
                <div class="flex flex-wrap gap-2.5 mt-4">
                    @foreach($concepten as $concept)
                    <span class="inline-block border border-[#C9D6E2] bg-white rounded-full px-4 py-[9px] text-sm font-medium">{{ $concept }}</span>
                    @endforeach
                </div>
            </div>

            <div class="w-full lg:flex-1 min-w-0 flex flex-col gap-4">
                <div class="bg-white rounded-[18px] px-6 sm:px-7 py-6 shadow-[0_12px_40px_rgba(11,22,32,0.08)]">
                    <div class="text-2xl font-extrabold">Kies een moment</div>
                    <p class="mt-1.5 text-[#4A5D6E] text-[15px] leading-normal">Plan je gratis strategiesessie van 30 minuten op ons kantoor in Eerbeek.</p>
                </div>
                <div class="bg-white border border-[#DCE5EE] rounded-[18px] overflow-hidden">
                    <ol class="ss-stappen flex justify-center gap-[18px] p-3.5 border-b border-[#E6ECF2] text-[13px] text-[#6B7C8C]">
                        <li class="ss-stap is-actief" data-stap="1"><span aria-hidden="true">●</span> Gegevens invullen</li>
                        <li class="ss-stap" data-stap="2"><span aria-hidden="true">●</span> Moment kiezen</li>
                    </ol>

                    <form class="strategiesessie-form px-6 sm:px-7 py-6 flex flex-col gap-3.5" novalidate>
                        <div class="text-lg font-bold">Strategiesessie Fitness Aannemer</div>
                        @php $veld = 'border border-[#C9D6E2] rounded-lg px-3 py-[11px] text-[15px] font-normal text-[#0B1620] bg-[#F8FAFC] focus:outline-none focus:border-[#1F86C6] focus:ring-2 focus:ring-[#1F86C6]/20'; $label = 'flex flex-col gap-1.5 text-[13px] font-semibold text-[#3C4A57]'; @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="{{ $label }}">Voornaam *<input type="text" name="voornaam" autocomplete="given-name" required maxlength="120" class="{{ $veld }}"></label>
                            <label class="{{ $label }}">Achternaam *<input type="text" name="achternaam" autocomplete="family-name" required maxlength="120" class="{{ $veld }}"></label>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="{{ $label }}">Telefoon *<input type="tel" name="telefoon" autocomplete="tel" required maxlength="20" class="{{ $veld }}"></label>
                            <label class="{{ $label }}">E-mail *<input type="email" name="email" autocomplete="email" required maxlength="255" class="{{ $veld }}"></label>
                        </div>
                        <label class="{{ $label }}">Wat ga je doen? *
                            <select name="plan" required class="{{ $veld }}">
                                @foreach($c['plannen'] as $plan)<option value="{{ $plan }}">{{ $plan }}</option>@endforeach
                            </select>
                        </label>
                        <label class="{{ $label }}">Budget *
                            <select name="budget" required class="{{ $veld }}">
                                @foreach($c['budgetten'] as $waarde => $tekst)<option value="{{ $waarde }}">{{ $tekst }}</option>@endforeach
                            </select>
                        </label>
                        @foreach(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $utm)
                        <input type="hidden" name="{{ $utm }}">
                        @endforeach
                        <p class="ss-fout hidden text-red-600 text-sm" role="alert"></p>
                        <button type="submit" class="{{ $knop }} !rounded-[10px] mt-1.5 py-[15px] text-base w-full cursor-pointer disabled:opacity-70">
                            {{ $c['agenda_url'] ? 'Ga verder en kies een moment' : 'Vraag je strategiesessie aan' }}
                        </button>
                        <p class="text-[#6B7C8C] text-xs leading-normal">Lees in ons <a href="{{ url('/privacybeleid') }}" target="_blank" rel="noopener" class="text-[#1F86C6] underline">privacybeleid</a> hoe we met je gegevens omgaan.</p>
                    </form>
                    {{-- Stap 2 (moment kiezen) staat op de bedankpagina /bedankt/strategiesessie. --}}
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="bg-white text-[#0B1620] px-4 sm:px-6 py-16 sm:py-24">
        <div class="max-w-[1200px] mx-auto flex flex-col lg:flex-row gap-10 lg:gap-16 items-start">
            <div class="w-full lg:flex-[1_1_360px] min-w-0">
                <p class="text-[#1F86C6] text-[13px] font-bold tracking-[2px] uppercase">Veelgestelde vragen</p>
                <h2 class="mt-3 text-[34px] sm:text-[46px] leading-[1.1] font-extrabold tracking-[-1px]">Alles wat je wilt <span class="text-[#1F86C6]">weten</span></h2>
                <p class="mt-[18px] text-[#4A5D6E] text-[15px] leading-[1.7] max-w-[380px]">Heb je een vraag die hier niet bij staat? Neem dan gerust contact met ons op voor een vrijblijvend gesprek.</p>
                <a href="#aanvragen" class="inline-flex items-center gap-2.5 mt-7 bg-[#1F86C6] hover:bg-[#1A73AE] text-white no-underline font-bold text-[15px] px-[26px] py-3.5 rounded-full transition-colors">Stel je vraag <span aria-hidden="true">→</span></a>
            </div>
            <div class="w-full lg:flex-[2_1_560px] min-w-0 border-t border-[#DCE5EE]">
                @foreach($faq as [$vraag, $antwoord])
                <details class="border-b border-[#DCE5EE] py-6" @if($loop->first) open @endif>
                    <summary class="flex justify-between items-center gap-5 cursor-pointer">
                        <span class="text-[#1F86C6] text-[17px] font-bold leading-[1.4]">{{ $vraag }}</span>
                        <span aria-hidden="true" class="faq-icoon shrink-0 w-8 h-8 rounded-full border border-[#B9D7EE] bg-[#EEF5FB] text-[#1F86C6] flex items-center justify-center text-lg font-medium"></span>
                    </summary>
                    <p class="mt-[18px] sm:mr-14 text-[#4A5D6E] text-[15px] leading-[1.7]">{{ $antwoord }}</p>
                </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Alleen de verplichte links, in een nieuw tabblad zodat de pagina open blijft --}}
    <div class="bg-[#0B1620] border-t border-[#24364A] px-4 sm:px-6 py-6">
        <div class="max-w-[1200px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#8FA3B6]">
            <span>© {{ date('Y') }} Fitness Aannemer · Soerense Zand Zuid 13, Eerbeek</span>
            <span class="flex gap-5">
                <a href="{{ url('/privacybeleid') }}" target="_blank" rel="noopener" class="text-[#8FA3B6] hover:text-white">Privacybeleid</a>
                <a href="{{ url('/cookies') }}" target="_blank" rel="noopener" class="text-[#8FA3B6] hover:text-white">Cookies</a>
            </span>
        </div>
    </div>

    {{-- Reviews in een pop-up, zodat bezoekers niet naar Google weggaan (feedback CC). Alleen
         letterlijke citaten uit aangeleverde reviews: de drie uitgeschreven reviews en config/reviews.php. --}}
    @php
        $alGetoond = collect($reviewsUitgeschreven)->map(fn ($r) => strtok($r['naam'], ','))->all();
        $meerCitaten = collect($reviews['citaten'])->reject(fn ($q) => in_array($q['naam'], $alGetoond, true));
    @endphp
    <dialog id="reviews-popup" aria-labelledby="reviews-popup-titel" class="lp-reviews m-auto w-[calc(100%-2rem)] max-w-[760px] max-h-[85vh] rounded-[20px] bg-[#0B1620] text-white border border-[#2B5374] p-0 backdrop:bg-[#06121B]/80">
        <div class="flex items-start justify-between gap-4 px-6 sm:px-8 pt-6 sm:pt-7 pb-4 border-b border-[#24364A]">
            <div>
                <div class="text-[#F5B301] tracking-[2px]" aria-hidden="true">★★★★★</div>
                <h2 id="reviews-popup-titel" class="mt-1 text-2xl sm:text-[28px] font-extrabold tracking-[-0.5px]">5,0 uit 35 Google-reviews</h2>
            </div>
            <button type="button" data-reviews-close class="shrink-0 w-10 h-10 rounded-full bg-[#13212D] border border-[#3A5168] hover:border-[#4FB2EE] text-white flex items-center justify-center cursor-pointer" aria-label="Sluit de reviews"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="overflow-y-auto max-h-[calc(85vh-110px)] px-6 sm:px-8 py-6 space-y-4" data-lenis-prevent>
            @foreach($reviewsUitgeschreven as $r)
            <figure class="m-0 bg-[#13212D] border border-[#24364A] rounded-2xl p-5">
                <div class="text-[#F5B301] text-sm tracking-[2px]" aria-label="5 sterren">★★★★★</div>
                <blockquote class="mt-2.5 text-[#DCE5EE] text-[15px] leading-[1.65]">"{{ $r['tekst'] }}"</blockquote>
                <figcaption class="mt-3 font-bold text-sm">{{ $r['naam'] }}<span class="text-[#A9BCCD] font-normal"> · {{ $r['rol'] }}</span></figcaption>
            </figure>
            @endforeach
            @foreach($meerCitaten as $q)
            <figure class="m-0 bg-[#13212D] border border-[#24364A] rounded-2xl p-5">
                <div class="text-[#F5B301] text-sm tracking-[2px]" aria-label="5 sterren">★★★★★</div>
                <blockquote class="mt-2.5 text-[#DCE5EE] text-[15px] leading-[1.65]">"{{ $q['citaat'] }}"</blockquote>
                <figcaption class="mt-3 font-bold text-sm">{{ $q['naam'] }}@if($q['rol'])<span class="text-[#A9BCCD] font-normal"> · {{ $q['rol'] }}</span>@endif</figcaption>
            </figure>
            @endforeach
        </div>
    </dialog>
</div>
@endsection
