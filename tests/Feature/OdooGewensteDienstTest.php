<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * De gekozen dienst gaat naar het Odoo-keuzeveld x_studio_gewenste_dienst, zodat het
 * team erop kan rapporteren. De tekst in de omschrijving blijft staan.
 */
class OdooGewensteDienstTest extends TestCase
{
    use RefreshDatabase;

    /** Alle aanroepen naar Odoo: [model, methode, argumenten]. */
    private array $aanroepen = [];

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        config(['odoo.url' => 'https://odoo.test', 'odoo.db' => 'db', 'odoo.username' => 'u', 'odoo.api_key' => 'k']);

        Http::fake(function (Request $request) {
            $args = $request->data()['params']['args'];
            if ($request->data()['params']['service'] === 'common') {
                return Http::response(['result' => 7]);
            }
            [, , , $model, $methode, $waarden] = $args;
            $this->aanroepen[] = [$model, $methode, $waarden];

            return Http::response(['result' => match ($methode) {
                'create' => 55,
                'search_read' => [],
                default => true,
            }]);
        });
    }

    private function verstuur(string $dienst): void
    {
        $this->post('/vrijblijvend-adviesgesprek', [
            'ruimte_type' => 'Homegym', 'oppervlakte' => '0 - 100 m2', 'dienst' => $dienst,
            'naam' => 'Test', 'email' => 'test@example.com', 'telefoon' => '0612345678',
        ])->assertRedirect();
    }

    private function geschrevenDienst(): ?string
    {
        foreach ($this->aanroepen as [$model, $methode, $waarden]) {
            if ($model === 'crm.lead' && $methode === 'write' && isset($waarden[1]['x_studio_gewenste_dienst'])) {
                $this->assertSame([55], $waarden[0]);

                return $waarden[1]['x_studio_gewenste_dienst'];
            }
        }

        return null;
    }

    public function test_elke_dienst_uit_het_formulier_krijgt_de_sleutel_van_odoo(): void
    {
        $verwacht = [
            'Interieur ontwerp en turn key realisatie' => 'interieur_ontwerp_turnkey',
            'Interieur ontwerp' => 'interieur_ontwerp',
            'Apparatuur' => 'apparatuur',
            'Overig' => 'overig',
        ];

        foreach ($verwacht as $dienst => $sleutel) {
            $this->aanroepen = [];
            $this->verstuur($dienst);
            $this->assertSame($sleutel, $this->geschrevenDienst(), $dienst);
        }
    }

    public function test_de_dienst_blijft_ook_in_de_omschrijving_staan(): void
    {
        $this->verstuur('Apparatuur');

        $create = collect($this->aanroepen)->first(fn ($a) => $a[0] === 'crm.lead' && $a[1] === 'create');
        $this->assertStringContainsString('Dienst: Apparatuur', $create[2][0]['description']);
        $this->assertArrayNotHasKey('x_studio_gewenste_dienst', $create[2][0]);
    }

    public function test_onbekende_dienst_en_ebook_schrijven_het_veld_niet(): void
    {
        $this->verstuur('Iets anders');
        $this->assertNull($this->geschrevenDienst());

        $this->aanroepen = [];
        $this->postJson('/api/ebook-download', ['naam' => 'Test', 'email' => 'test@example.com', 'telefoon' => '0612345678', 'ebook' => 'lease'])->assertOk();
        $this->assertNotEmpty($this->aanroepen);
        $this->assertNull($this->geschrevenDienst());
    }
}
