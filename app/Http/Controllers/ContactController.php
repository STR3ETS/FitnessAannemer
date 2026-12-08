<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;
use App\Mail\AdviesgesprekAanvraag;
use App\Services\OdooService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'ruimte_type' => 'required|string|max:100',
            'oppervlakte' => 'required|string|max:50',
            'dienst' => 'required|string|max:100',
            'bericht' => 'nullable|string|max:2000',
            'naam' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefoon' => 'required|string|max:20',
            'bedrijfsnaam' => 'nullable|string|max:255',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_term' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
        ]);
        $validated = $this->metCampagnenaam($validated);

        Submission::create([
            'type' => 'adviesgesprek',
            'naam' => $validated['naam'],
            'email' => $validated['email'],
            'telefoon' => $validated['telefoon'],
            'bedrijfsnaam' => $validated['bedrijfsnaam'] ?? null,
            'data' => $validated,
        ]);

        Mail::to(config('mail.to_address', 'info@fitnessaannemer.nl'))
            ->send(new AdviesgesprekAanvraag($validated));

        try {
            $odoo = new OdooService();
            if ($odoo->isConfigured()) {
                $leadId = $odoo->createLead($validated);
                Log::info("Odoo lead created: #{$leadId}");
            }
        } catch (\Exception $e) {
            Log::error('Odoo lead creation failed: ' . $e->getMessage());
        }

        $dienstSlugs = [
            'Interieur ontwerp en turn key realisatie' => 'turnkey',
            'Apparatuur' => 'apparatuur',
            'Interieur ontwerp' => 'interieur-ontwerp',
            'Overig' => 'overig',
        ];
        $slug = $dienstSlugs[$validated['dienst']] ?? 'overig';

        return redirect("/bedankt/{$slug}");
    }

    public function bedankt(string $dienst)
    {
        $pages = [
            'turnkey' => ['title' => 'Interieur ontwerp en turn key realisatie', 'value' => 100],
            'apparatuur' => ['title' => 'Apparatuur', 'value' => 50],
            'interieur-ontwerp' => ['title' => 'Interieur ontwerp', 'value' => 25],
            'overig' => ['title' => 'Overig', 'value' => 10],
        ];

        if (!isset($pages[$dienst])) {
            abort(404);
        }

        return view('bedankt', [
            'dienst' => $dienst,
            'dienstTitle' => $pages[$dienst]['title'],
            'conversionValue' => $pages[$dienst]['value'],
        ]);
    }

    public function submitOfferte(Request $request)
    {
        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefoon' => 'required|string|max:20',
            'bedrijf' => 'nullable|string|max:255',
            'type_ruimte' => 'required|string|max:100',
            'oppervlakte' => 'nullable|string|max:50',
            'budget' => 'nullable|string|max:50',
            'diensten' => 'nullable|array',
            'diensten.*' => 'string|max:100',
            'bericht' => 'nullable|string|max:2000',
            'bestanden' => 'nullable|array|max:5',
            'bestanden.*' => 'file|max:10240',
        ]);

        $bestanden = $request->file('bestanden', []);

        $storedPaths = [];
        foreach ($bestanden as $file) {
            if ($file && $file->isValid()) {
                $storedPaths[] = $file->store('submissions', 'local');
            }
        }

        Submission::create([
            'type' => 'offerte',
            'naam' => $validated['naam'],
            'email' => $validated['email'],
            'telefoon' => $validated['telefoon'],
            'bedrijfsnaam' => $validated['bedrijf'] ?? null,
            'data' => $validated,
            'bestanden' => $storedPaths ?: null,
        ]);

        Mail::to(config('mail.to_address', 'info@fitnessaannemer.nl'))
            ->send(new \App\Mail\OfferteAanvraag($validated, $bestanden));

        try {
            $odoo = new OdooService();
            if ($odoo->isConfigured()) {
                $offerteData = [
                    'naam' => $validated['naam'],
                    'email' => $validated['email'],
                    'telefoon' => $validated['telefoon'],
                    'bedrijfsnaam' => $validated['bedrijf'] ?? '',
                    'ruimte_type' => $validated['type_ruimte'],
                    'oppervlakte' => $validated['oppervlakte'] ?? '',
                    'budget' => $validated['budget'] ?? '',
                    'bericht' => ($validated['bericht'] ?? '') . "\n\nGewenste diensten: " . implode(', ', $validated['diensten'] ?? []),
                ];
                $leadId = $odoo->createLead($offerteData);
                Log::info("Odoo offerte lead created: #{$leadId}");
            }
        } catch (\Exception $e) {
            Log::error('Odoo offerte lead creation failed: ' . $e->getMessage());
        }

        return back()->with('offerte_success', true);
    }

    /** Google Ads geeft alleen het campagne-ID mee; zet dat om naar de naam uit config/campagnes.php. */
    public static function metCampagnenaam(array $validated): array
    {
        $naam = config('campagnes.google_ads.' . ($validated['utm_campaign'] ?? ''));

        if ($naam && ($validated['utm_source'] ?? '') === 'google') {
            $validated['utm_campaign'] = $naam;
        }

        return $validated;
    }

    /**
     * 'viaMail' => true: de bezoeker krijgt het e-book niet op de pagina, maar via de mailflow
     * die Odoo start op de leadnaam ('odooName'). Zet dit alleen aan als in Odoo een actieve
     * campagne op precies die naam filtert en mail 1 naar de pdf zelf linkt.
     */
    private array $ebooks = [
        'starten-sportschool' => [
            'title' => 'E-book Start je eigen sportschool',
            'odooName' => 'Website E-book starten sportschool',
            'viaMail' => true,
            'metaDesc' => 'Gratis e-book: alles wat je moet weten om je eigen sportschool te starten. Van businessplan tot inrichting en opening.',
            'heroImage' => 'assets/e-book.jpeg',
            'heroTitle' => 'Start je eigen <span class="text-primary">sportschool</span>',
            'heroDesc' => 'Alles wat je moet weten voordat je begint: van concept en businessplan tot inrichting en opening. Vraag ons gratis e-book aan en start goed voorbereid.',
            'coverImage' => 'assets/e-book.jpeg',
            'formTitle' => 'Van idee tot <span class="text-primary">succesvolle sportschool</span>',
            'formDesc' => 'Alles wat je moet weten voordat je begint: van concept en businessplan tot inrichting en opening. Vraag ons gratis e-book aan en start goed voorbereid.',
            'usps' => ['Stap-voor-stap van idee tot opening', 'Praktische checklists en budgettips', 'Inzichten uit 40+ gerealiseerde projecten'],
            'pdfFile' => 'EBook_Startende_Ondernemers.pdf',
            'contentTitle' => 'Alles over je <span class="text-primary">sportschool starten</span>',
            'extraSections' => [
                ['icon' => 'lightbulb', 'title' => 'Van concept tot plan', 'desc' => 'Hoe je jouw visie vertaalt naar een concreet businessplan dat investeerders en verhuurders overtuigt.'],
                ['icon' => 'euro-sign', 'title' => 'Financiering en budget', 'desc' => 'Wat een sportschool starten kost, welke financieringsvormen er zijn en hoe je slim investeert.'],
                ['icon' => 'ruler-combined', 'title' => 'Inrichting en apparatuur', 'desc' => 'Hoe je de juiste apparatuur kiest en jouw ruimte optimaal indeelt voor jouw doelgroep.'],
            ],
        ],
        'pilates' => [
            'title' => 'E-book Pilates studio inrichten',
            'odooName' => 'Website E-book pilates',
            'viaMail' => true,
            'metaDesc' => 'Gratis e-book: alles over het inrichten van een pilates studio. Van reformers en apparatuur tot ruimte-indeling en sfeer.',
            'heroImage' => 'assets/e-book.jpeg',
            'heroTitle' => 'Pilates studio <span class="text-primary">inrichten</span>',
            'heroDesc' => 'Alles wat je moet weten over het opzetten en inrichten van een succesvolle pilates studio. Van reformers tot sfeer en beleving.',
            'coverImage' => 'assets/e-book.jpeg',
            'formTitle' => 'Jouw pilates studio <span class="text-primary">succesvol inrichten</span>',
            'formDesc' => 'Van de juiste reformers en apparatuur tot ruimte-indeling en sfeer. Vraag ons gratis e-book aan en richt jouw pilates studio professioneel in.',
            'usps' => ['Reformer keuze en positionering', 'Sfeer en beleving creeren', 'Praktische tips uit onze projecten'],
            'pdfFile' => 'EBook_Pilates_FitnessAannemer.pdf',
            'contentTitle' => 'Alles over je <span class="text-primary">pilates studio</span>',
            'extraSections' => [
                ['icon' => 'spa', 'title' => 'Sfeer en beleving', 'desc' => 'Hoe je met verlichting, kleuren en materialen de juiste sfeer creert voor jouw pilates studio.'],
                ['icon' => 'dumbbell', 'title' => 'Apparatuur kiezen', 'desc' => 'Welke reformers en props je nodig hebt en waar je op moet letten bij de aanschaf.'],
                ['icon' => 'drafting-compass', 'title' => 'Ruimte-indeling', 'desc' => 'Hoe je de beschikbare ruimte optimaal benut voor groepslessen en privesessies.'],
            ],
        ],
        'lease' => [
            'title' => 'E-book Leasing en financiering',
            'odooName' => 'Website E-book lease',
            'metaDesc' => 'Gratis e-book: alles over leasing en financiering van fitnessapparatuur. Vergelijk opties en maak de juiste keuze voor jouw gym.',
            'heroImage' => 'assets/e-book.jpeg',
            'heroTitle' => 'Leasing en <span class="text-primary">financiering</span>',
            'heroDesc' => 'Alles over de financieringsmogelijkheden voor jouw fitnessapparatuur. Van operational lease tot koop: vergelijk de opties en kies wat bij jou past.',
            'coverImage' => 'assets/e-book.jpeg',
            'formTitle' => 'Slim investeren in <span class="text-primary">fitnessapparatuur</span>',
            'formDesc' => 'Kopen, leasen of een combinatie? Download ons gratis e-book en ontdek welke financieringsvorm het beste past bij jouw situatie.',
            'usps' => ['Vergelijking lease vs. koop', 'Rekenvoorbeelden en scenario\'s', 'Tips voor de beste deal'],
            'pdfFile' => 'EBook_Lease.pdf',
            'contentTitle' => 'Alles over <span class="text-primary">financiering</span>',
            'extraSections' => [
                ['icon' => 'calculator', 'title' => 'Lease vs. koop', 'desc' => 'De voor- en nadelen van leasen versus kopen, met concrete rekenvoorbeelden voor jouw situatie.'],
                ['icon' => 'file-contract', 'title' => 'Contractvormen', 'desc' => 'Operational lease, financial lease of huurkoop: wat zijn de verschillen en waar let je op?'],
                ['icon' => 'piggy-bank', 'title' => 'Slim budgetteren', 'desc' => 'Hoe je jouw investering spreidt en je cashflow gezond houdt vanaf dag een.'],
            ],
        ],
        'break-even' => [
            'title' => 'E-book Break-even en terugverdientijd',
            'odooName' => 'Website E-book break-even en terugverdientijd',
            'viaMail' => true,
            'metaDesc' => 'Gratis e-book: bereken de break-even en terugverdientijd van je sportschool. Stap voor stap uitgerekend, met een rekenkaart voor je eigen plan.',
            'heroImage' => 'assets/ebooks/break-even-omslag.webp',
            'heroTitle' => 'Break-even en <span class="text-primary">terugverdientijd</span>',
            'heroDesc' => 'Bij hoeveel leden ben je uit de kosten, en wanneer heb je je investering terug? Dit gratis e-book rekent het stap voor stap uit voor een sportschool.',
            'coverImage' => 'assets/ebooks/break-even-pagina.webp',
            'coverHeel' => true,
            'formTitle' => 'Wanneer verdien je het <span class="text-primary">terug?</span>',
            'formDesc' => 'Veel sportscholen gaan open zonder dat de eigenaar weet bij hoeveel leden hij uit de kosten is. In dit e-book volg je een voorbeeldgym en reken je daarna je eigen plan door.',
            'usps' => ['Stap voor stap uitgerekend met een voorbeeldgym', 'Rekenkaart voor je eigen plan', 'Voor starters en bestaande sportscholen'],
            'pdfFile' => 'EBook_BreakEven_Terugverdientijd.pdf',
            'contentTitle' => 'Alles over <span class="text-primary">break-even en terugverdientijd</span>',
            'extraSections' => [
                ['icon' => 'list-check', 'title' => 'Alle kosten op tafel', 'desc' => 'Investering, kosten voor de opening en vaste lasten: welke posten tellen mee, en welke worden het vaakst vergeten.'],
                ['icon' => 'users', 'title' => 'Hoeveel leden heb je nodig?', 'desc' => 'Wat een lid je echt oplevert, en bij welk ledenaantal je inkomsten je kosten dekken.'],
                ['icon' => 'shield-halved', 'title' => 'Wat als het tegenvalt?', 'desc' => 'Hoeveel buffer je achter de hand houdt, en de rekenfouten die het vaakst worden gemaakt.'],
            ],
        ],
        'endure-club' => [
            'title' => 'E-book Bedrijfsplan Endure Club',
            'odooName' => 'Website E-book bedrijfsplan Endure Club',
            'viaMail' => true,
            'metaDesc' => 'Gratis e-book: voorbeeld-businessplan voor een endurance-concept. Fietsen, lopen, zwemmen en coaching onder één dak, doorgerekend in twee scenario\'s.',
            'heroImage' => 'assets/ebooks/endure-club-omslag.webp',
            'heroTitle' => 'Bedrijfsplan voor <span class="text-primary">Endure Club</span>',
            'heroDesc' => 'Fietsen, lopen, zwemmen en coaching onder één dak. Een uitgewerkt voorbeeld-businessplan voor een endurance-concept, van doelgroep en aanbod tot investering en terugverdientijd.',
            'coverImage' => 'assets/ebooks/endure-club-pagina.webp',
            'coverHeel' => true,
            'formTitle' => 'Een nieuw concept, <span class="text-primary">doorgerekend</span>',
            'formDesc' => 'Endure Club is een fictieve club voor duursporters die trainen voor een doel. Het e-book laat zien hoe je zo\'n concept opbouwt en wat ervoor nodig is om het rendabel te maken. Bedoeld als inspiratie, niet als blauwdruk.',
            'usps' => ['Voorbeeld-businessplan, van concept tot exploitatie', 'Doorgerekend in een basis- en een ambitieus scenario', 'Vijf ideeën die je in elke gym kunt toepassen'],
            'pdfFile' => 'EBook_EndureClub.pdf',
            'contentTitle' => 'Alles over het <span class="text-primary">endurance-concept</span>',
            'extraSections' => [
                ['icon' => 'person-running', 'title' => 'Concept en doelgroep', 'desc' => 'Voor wie een endurance-club is, wat je aanbiedt en hoe het prijsmodel eruitziet.'],
                ['icon' => 'chart-line', 'title' => 'Investering en terugverdientijd', 'desc' => 'Wat het concept kost, hoeveel leden er nodig zijn en wanneer het zich terugverdient, in twee scenario\'s.'],
                ['icon' => 'dumbbell', 'title' => 'Een zone in je bestaande gym', 'desc' => 'Wat je als bestaande sportschool van deze trend kunt overnemen, zonder een nieuwe club te openen.'],
            ],
        ],
    ];

    public function ebook(string $slug)
    {
        if (!isset($this->ebooks[$slug])) {
            abort(404);
        }

        return view('ebooks._template', array_merge(
            $this->ebooks[$slug],
            ['slug' => $slug]
        ));
    }

    /**
     * Bedankpagina na een e-bookaanvraag. Met ?ebook=<slug> weet de pagina om welk e-book het
     * gaat en kan ze een directe download bieden aan wie de mail uit Odoo niet krijgt.
     */
    public function bedanktEbook(Request $request)
    {
        $slug = $request->query('ebook');
        $ebook = is_string($slug) ? ($this->ebooks[$slug] ?? null) : null;

        return view('bedankt-ebook', [
            'ebookSlug' => $ebook ? $slug : null,
            'pdfFile' => $ebook['pdfFile'] ?? null,
            'viaDownload' => $request->query('via') === 'download',
        ]);
    }

    public function ebookDownload(Request $request)
    {
        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefoon' => 'required|string|max:20',
            'ebook' => 'required|string|max:50',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_term' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
        ]);
        $validated = $this->metCampagnenaam($validated);

        $ebookData = $this->ebooks[$validated['ebook']] ?? null;
        $odooName = $ebookData ? $ebookData['odooName'] : 'Website E-book onbekend';

        Submission::create([
            'type' => 'ebook',
            'naam' => $validated['naam'],
            'email' => $validated['email'],
            'telefoon' => $validated['telefoon'],
            'data' => $validated,
        ]);

        $leadInOdoo = false;

        try {
            $odoo = new OdooService();
            if ($odoo->isConfigured()) {
                $leadId = $odoo->createLead([
                    'naam' => $validated['naam'],
                    'email' => $validated['email'],
                    'telefoon' => $validated['telefoon'],
                    'ruimte_type' => $odooName,
                    'oppervlakte' => '',
                    'bedrijfsnaam' => '',
                    'utm_source' => $validated['utm_source'] ?? '',
                    'utm_medium' => $validated['utm_medium'] ?? '',
                    'utm_campaign' => $validated['utm_campaign'] ?? '',
                    'utm_term' => $validated['utm_term'] ?? '',
                    'utm_content' => $validated['utm_content'] ?? '',
                ]);
                Log::info("Odoo ebook lead created: #{$leadId}");
                $leadInOdoo = true;
            }
        } catch (\Exception $e) {
            Log::error('Odoo ebook lead creation failed: ' . $e->getMessage());
        }

        // De mail met het e-book komt uit Odoo. Zonder lead daar komt er geen mail,
        // dus dan laat de pagina het e-book alsnog direct downloaden.
        $viaMail = $leadInOdoo && ($ebookData['viaMail'] ?? false);

        return response()->json(['status' => 'ok', 'levering' => $viaMail ? 'mail' : 'download']);
    }
}
