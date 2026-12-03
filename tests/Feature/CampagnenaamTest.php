<?php

namespace Tests\Feature;

use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Google Ads geeft alleen het campagne-ID mee. De site zet dat om naar de naam,
 * zodat de aanvraag en de lead in Odoo een leesbare campagne hebben.
 */
class CampagnenaamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();   // er gaat niets naar Odoo
        Mail::fake();
    }

    public function test_ebook_aanvraag_krijgt_de_campagnenaam(): void
    {
        $this->postJson('/api/ebook-download', [
            'naam' => 'Test', 'email' => 'test@example.com', 'telefoon' => '0612345678', 'ebook' => 'starten-sportschool',
            'utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => '23982419667',
        ])->assertOk();

        $this->assertSame('Youtube – ebook', Submission::first()->data['utm_campaign']);
    }

    public function test_adviesgesprek_krijgt_de_campagnenaam(): void
    {
        $this->post('/vrijblijvend-adviesgesprek', [
            'ruimte_type' => 'Sportschool', 'oppervlakte' => '1000 - 1500 m2', 'dienst' => 'Apparatuur',
            'naam' => 'Test', 'email' => 'test@example.com', 'telefoon' => '0612345678',
            'utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => '22720377977',
        ]);

        $this->assertSame('C&C – SEARCH – Merken', Submission::first()->data['utm_campaign']);
    }

    public function test_onbekend_id_en_andere_bronnen_blijven_ongewijzigd(): void
    {
        $basis = ['naam' => 'Test', 'email' => 'test@example.com', 'telefoon' => '0612345678', 'ebook' => 'lease'];

        $this->postJson('/api/ebook-download', $basis + ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => '99999999999']);
        $this->postJson('/api/ebook-download', $basis + ['utm_source' => 'facebook', 'utm_medium' => 'ads', 'utm_campaign' => 'lease']);

        $this->assertSame(['99999999999', 'lease'], Submission::orderBy('id')->get()->map(fn ($s) => $s->data['utm_campaign'])->all());
    }
}
