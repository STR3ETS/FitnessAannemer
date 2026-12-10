<?php

namespace Tests\Feature;

use App\Mail\StrategiesessieAanvraag;
use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Landingspagina /strategiesessie: stap 1 is ons formulier (lead naar Odoo en mail naar het team),
 * stap 2 de Google Agenda-afsprakenplanner uit config/strategiesessie.php.
 */
class StrategiesessieTest extends TestCase
{
    use RefreshDatabase;

    /** Alle aanroepen naar Odoo: [model, methode, argumenten]. */
    private array $aanroepen = [];

    private array $aanvraag = [
        'voornaam' => 'Test', 'achternaam' => 'Ondernemer', 'telefoon' => '0612345678',
        'email' => 'test@example.com', 'plan' => 'Nieuwe gym openen', 'budget' => '150.000 - 250.000',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        config(['odoo.url' => 'https://odoo.test', 'odoo.db' => 'db', 'odoo.username' => 'u', 'odoo.api_key' => 'k']);

        Http::fake(function (Request $request) {
            if ($request->data()['params']['service'] === 'common') {
                return Http::response(['result' => 7]);
            }
            [, , , $model, $methode, $waarden] = $request->data()['params']['args'];
            $this->aanroepen[] = [$model, $methode, $waarden];

            return Http::response(['result' => match ($methode) {
                'create' => 55,
                'search_read' => [],
                default => true,
            }]);
        });
    }

    public function test_de_pagina_laadt_met_eigen_kop_en_alle_knoppen_naar_het_formulier(): void
    {
        $this->withoutVite();
        config(['strategiesessie.plekken_vrij' => 1, 'strategiesessie.budgetgrens_kort' => '€150K']);

        $html = $this->get('/strategiesessie')->assertOk()
            ->assertSee('Deze maand nog maar 1 plek vrij')
            ->assertSee('Ondernemers met €150K+ budget:')
            ->assertSee('id="aanvragen"', false)
            ->assertSee('data-youtube-id="Ws7YIJjgXpA"', false)
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertDontSee('id="main-header"', false)
            ->getContent();

        $this->assertGreaterThanOrEqual(4, substr_count($html, 'href="#aanvragen"'));
    }

    /** Bezoekers uit advertenties moeten op de pagina blijven (feedback CC, 10 december 2026). */
    public function test_niets_op_de_pagina_leidt_de_bezoeker_weg(): void
    {
        $this->withoutVite();

        $html = $this->get('/strategiesessie')->assertOk()
            ->assertDontSee('Klaar om jouw gym')
            ->assertDontSee('<footer', false)
            ->assertDontSee('google.com/search', false)
            ->assertDontSee('instagram.com', false)
            ->assertSee('data-reviews-open', false)
            ->assertSee('id="reviews-popup"', false)
            ->getContent();

        // Alleen ankers op de pagina, en de verplichte links in een nieuw tabblad.
        preg_match_all('~<a\s[^>]*href="([^"#][^"]*)"[^>]*>~', $html, $links, PREG_SET_ORDER);
        foreach ($links as [$tag, $href]) {
            $this->assertStringContainsString('target="_blank"', $tag, "link naar $href haalt de bezoeker van de pagina");
        }
    }

    public function test_de_reviewspopup_toont_alleen_aangeleverde_citaten_zonder_dubbelingen(): void
    {
        $this->withoutVite();
        $html = $this->get('/strategiesessie')->getContent();
        $popup = substr($html, strpos($html, 'id="reviews-popup"'));

        foreach (config('reviews.citaten') as $q) {
            if (in_array($q['naam'], ['Jorald van Werven', 'Lars Tegelaars'], true)) {
                continue; // staan er al met hun hele review
            }
            $this->assertStringContainsString(e($q['citaat']), $popup);
        }
        $this->assertSame(1, substr_count($popup, 'Jorald van Werven'));
        $this->assertSame(1, substr_count($popup, 'Lars Tegelaars'));
    }

    public function test_de_vrije_plekken_lopen_elke_maand_vanzelf_af(): void
    {
        $this->withoutVite();
        config(["strategiesessie.plekken_vrij" => null, "strategiesessie.afbouw" => [1 => 3, 3 => 2, 7 => 1]]);

        $verwacht = ["2027-01-01 08:00" => "nog maar 3 plekken vrij", "2027-01-02 23:30" => "nog maar 3 plekken vrij", "2027-01-03 09:00" => "nog maar 2 plekken vrij", "2027-01-07 09:00" => "nog maar 1 plek vrij", "2027-01-31 22:00" => "nog maar 1 plek vrij", "2027-02-01 09:00" => "nog maar 3 plekken vrij"];
        foreach ($verwacht as $moment => $tekst) {
            $this->travelTo(\Illuminate\Support\Carbon::parse($moment, "Europe/Amsterdam"));
            $this->get("/strategiesessie")->assertSee("Deze maand " . $tekst);
        }
        $this->travelBack();
    }

    public function test_de_schaarstebalk_volgt_het_aantal_vrije_plekken(): void
    {
        $this->withoutVite();

        config(['strategiesessie.plekken_vrij' => 2]);
        $this->get('/strategiesessie')->assertSee('Deze maand nog maar 2 plekken vrij');

        config(['strategiesessie.plekken_vrij' => 0]);
        $this->get('/strategiesessie')->assertSee('Deze maand zijn alle plekken bezet');
    }

    public function test_andere_paginas_houden_de_gewone_kop_en_het_adviesgesprek(): void
    {
        $this->withoutVite();

        $this->get('/over-ons')->assertOk()
            ->assertSee('id="main-header"', false)
            ->assertSee('Vrijblijvend adviesgesprek')
            ->assertDontSee('href="#aanvragen"', false);
    }

    public function test_aanvraag_maakt_een_lead_in_odoo_met_budget_en_dienst(): void
    {
        $this->postJson('/api/strategiesessie', $this->aanvraag + ['utm_source' => 'google', 'utm_medium' => 'cpc'])
            ->assertOk()
            ->assertJson(['status' => 'ok']);

        $create = collect($this->aanroepen)->first(fn ($a) => $a[0] === 'crm.lead' && $a[1] === 'create');
        $lead = $create[2][0];
        $this->assertSame('Website Strategiesessie - Test Ondernemer', $lead['name']);
        $this->assertSame('test@example.com', $lead['email_from']);
        $this->assertStringContainsString('Plan: Nieuwe gym openen', $lead['description']);
        $this->assertStringContainsString('Budget: €150.000 – €250.000', $lead['description']);

        $writes = collect($this->aanroepen)->filter(fn ($a) => $a[0] === 'crm.lead' && $a[1] === 'write')->map(fn ($a) => $a[2][1]);
        $budget = collect($writes->firstWhere('lead_properties')['lead_properties'])->firstWhere('name', 'a6751992a13d161f');
        $this->assertEquals(200000, $budget["value"]);
        $this->assertSame('interieur_ontwerp_turnkey', $writes->firstWhere('x_studio_gewenste_dienst')['x_studio_gewenste_dienst']);

        $this->assertSame(1, Submission::where('type', 'strategiesessie')->count());
        Mail::assertSent(StrategiesessieAanvraag::class, fn ($m) => $m->data['budget_label'] === '€150.000 – €250.000');
    }

    public function test_na_de_aanvraag_gaat_de_bezoeker_naar_de_bedankpagina(): void
    {
        $this->postJson('/api/strategiesessie', $this->aanvraag)->assertJson(['bedankt' => '/bedankt/strategiesessie']);
    }

    /** CC meet de leads op de bedankpagina (Colin, 8 december 2026). */
    public function test_de_bedankpagina_meet_de_conversie_en_toont_de_planner(): void
    {
        $this->withoutVite();
        config(['strategiesessie.agenda_url' => 'https://calendar.google.com/calendar/appointments/schedules/test?gv=true', 'strategiesessie.conversiewaarde' => 100]);

        $this->get('/bedankt/strategiesessie')->assertOk()
            ->assertSee("'event': 'generate_lead'", false)
            ->assertSee("'conversion_value': 100", false)
            ->assertSee("'dienst': 'strategiesessie'", false)
            ->assertSee("fbq('track', 'Lead'", false)
            ->assertSee('<iframe src="https://calendar.google.com/calendar/appointments/schedules/test?gv=true"', false)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertDontSee('Klaar om jouw gym');

        config(['strategiesessie.agenda_url' => null]);
        $this->get('/bedankt/strategiesessie')->assertOk()
            ->assertSee('We bellen je binnen één werkdag')
            ->assertDontSee('calendar.google.com', false);
    }

    public function test_de_andere_bedankpaginas_werken_nog(): void
    {
        $this->withoutVite();

        $this->get('/bedankt/turnkey')->assertOk()->assertSee("'dienst': 'turnkey'", false);
        $this->get('/bedankt/bestaat-niet')->assertNotFound();
    }

    public function test_onvolledige_of_verzonnen_keuzes_worden_geweigerd(): void
    {
        $this->postJson('/api/strategiesessie', ['voornaam' => 'Test'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['achternaam', 'telefoon', 'email', 'plan', 'budget']);

        $this->postJson('/api/strategiesessie', ['budget' => '1 miljoen'] + $this->aanvraag)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['budget']);

        $this->assertSame(0, Submission::count());
        $this->assertEmpty($this->aanroepen);
    }

    public function test_zonder_odoo_staat_de_aanvraag_toch_in_het_beheer_en_de_mail(): void
    {
        config(['odoo.url' => '']);

        $this->postJson('/api/strategiesessie', $this->aanvraag)->assertOk();

        $this->assertSame(1, Submission::where('type', 'strategiesessie')->count());
        Mail::assertSent(StrategiesessieAanvraag::class);
    }
}
