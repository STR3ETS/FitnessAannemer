<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * E-books met een mailflow in Odoo worden niet meer op de pagina gedownload: de bezoeker
 * vraagt het e-book aan en krijgt het via de mail die Odoo op de lead verstuurt. Komt de
 * lead niet in Odoo, dan komt die mail er ook niet en moet de bezoeker het e-book alsnog
 * direct krijgen.
 */
class EbookViaMailTest extends TestCase
{
    use RefreshDatabase;

    private array $aanvraag = ['naam' => 'Test', 'email' => 'test@example.com', 'telefoon' => '0612345678'];

    private function odooAan(bool $werkt = true): void
    {
        config(['odoo.url' => 'https://odoo.test', 'odoo.db' => 'db', 'odoo.username' => 'u', 'odoo.api_key' => 'k']);

        Http::fake(function (Request $request) use ($werkt) {
            if ($request->data()['params']['service'] === 'common') {
                return Http::response(['result' => 7]);
            }
            $methode = $request->data()['params']['args'][4];
            if ($methode === 'create' && ! $werkt) {
                return Http::response(['error' => ['data' => ['message' => 'Odoo weigert de lead']]]);
            }

            return Http::response(['result' => match ($methode) {
                'create' => 55,
                'search_read' => [],
                default => true,
            }]);
        });
    }

    private function odooUit(): void
    {
        config(['odoo.url' => '', 'odoo.db' => '', 'odoo.username' => '', 'odoo.api_key' => '']);
        Http::fake();
    }

    public function test_ebook_met_mailflow_wordt_per_mail_geleverd_als_de_lead_in_odoo_staat(): void
    {
        $this->odooAan();

        foreach (['starten-sportschool', 'pilates', 'break-even', 'endure-club'] as $slug) {
            $this->postJson('/api/ebook-download', $this->aanvraag + ['ebook' => $slug])
                ->assertOk()
                ->assertJson(['status' => 'ok', 'levering' => 'mail']);
        }
    }

    public function test_zonder_lead_in_odoo_krijgt_de_bezoeker_het_ebook_direct(): void
    {
        $this->odooAan(werkt: false);
        $this->postJson('/api/ebook-download', $this->aanvraag + ['ebook' => 'starten-sportschool'])
            ->assertOk()
            ->assertJson(['levering' => 'download']);

        $this->odooUit();
        $this->postJson('/api/ebook-download', $this->aanvraag + ['ebook' => 'starten-sportschool'])
            ->assertOk()
            ->assertJson(['levering' => 'download']);
    }

    public function test_ebook_zonder_mailflow_blijft_een_directe_download(): void
    {
        $this->odooAan();

        $this->postJson('/api/ebook-download', $this->aanvraag + ['ebook' => 'lease'])
            ->assertOk()
            ->assertJson(['levering' => 'download']);

        $this->postJson('/api/ebook-download', $this->aanvraag + ['ebook' => 'bestaat-niet'])
            ->assertOk()
            ->assertJson(['levering' => 'download']);
    }

    public function test_de_knop_past_bij_de_manier_van_leveren(): void
    {
        $this->withoutVite();
        Http::fake();

        foreach (['starten-sportschool', 'pilates', 'break-even', 'endure-club'] as $slug) {
            $this->get("/ebooks/$slug")->assertOk()
                ->assertSee('Vraag gratis e-book aan')
                ->assertDontSee('Download gratis e-book')
                ->assertDontSee('Download ons gratis e-book');
        }

        $this->get('/ebooks/lease')->assertOk()
            ->assertSee('Download gratis e-book')
            ->assertDontSee('Vraag gratis e-book aan');
    }

    public function test_de_bedankpagina_zegt_waar_het_ebook_te_vinden_is(): void
    {
        $this->withoutVite();

        $this->get('/bedankt-ebook?ebook=break-even')->assertOk()
            ->assertSee('Jouw e-book zit in je mail')
            ->assertSee('generate_lead', false)
            ->assertSee("'ebook': 'break-even'", false)
            ->assertDontSee('wordt direct gedownload');

        $this->get('/bedankt-ebook?ebook=lease&via=download')->assertOk()
            ->assertSee('wordt direct gedownload')
            ->assertSee('generate_lead', false)
            ->assertDontSee('zit in je mail');
    }

    /** Odoo verstuurt de mail niet altijd (dubbel adres, bounce): dan is er een reserve op de bedankpagina. */
    public function test_de_bedankpagina_heeft_een_reserve_voor_wie_geen_mail_krijgt(): void
    {
        $this->withoutVite();

        $pdfs = [
            'starten-sportschool' => 'EBook_Startende_Ondernemers.pdf',
            'pilates' => 'EBook_Pilates_FitnessAannemer.pdf',
            'break-even' => 'EBook_BreakEven_Terugverdientijd.pdf',
            'endure-club' => 'EBook_EndureClub.pdf',
        ];

        foreach ($pdfs as $slug => $pdf) {
            $this->get("/bedankt-ebook?ebook=$slug")->assertOk()
                ->assertSee('Mail niet ontvangen?')
                ->assertSee('href="' . asset($pdf) . '"', false);
        }
    }

    public function test_de_bedankpagina_werkt_ook_zonder_of_met_een_onbekend_ebook(): void
    {
        $this->withoutVite();

        foreach (['/bedankt-ebook', '/bedankt-ebook?ebook=bestaat-niet', '/bedankt-ebook?ebook[]=x'] as $pad) {
            $this->get($pad)->assertOk()
                ->assertSee('Jouw e-book zit in je mail')
                ->assertSee('generate_lead', false)
                ->assertSee('mailto:info@fitnessaannemer.nl', false)
                ->assertDontSee('.pdf', false);
        }
    }
}
