<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Advertenties landen soms op een oude URL. De doorverwijzing moet de klik-id
 * en utm-tags meenemen, anders is de herkomst van de bezoeker weg.
 */
class RedirectBehoudtQueryTest extends TestCase
{
    public function test_oude_url_neemt_de_klik_id_mee_naar_de_nieuwe_url(): void
    {
        $response = $this->get('/e-book-start-je-eigen-sportschool?gad_source=2&gad_campaignid=23982419667&gclid=abc123');

        $response->assertStatus(301);
        $doel = $response->headers->get('Location');
        $this->assertStringStartsWith('/ebooks/starten-sportschool?', parse_url($doel, PHP_URL_PATH).'?');
        parse_str((string) parse_url($doel, PHP_URL_QUERY), $query);
        $this->assertEquals(['gad_source' => '2', 'gad_campaignid' => '23982419667', 'gclid' => 'abc123'], $query);
    }

    public function test_zonder_query_verandert_er_niets(): void
    {
        $this->get('/e-book-start-je-eigen-sportschool')->assertStatus(301)->assertHeader('Location', '/ebooks/starten-sportschool');
    }

    public function test_doel_met_eigen_query_wordt_niet_aangepast(): void
    {
        \Illuminate\Support\Facades\Route::redirect('/oud/test', '/nieuw/test?vast=1', 301);

        $doel = $this->get('/oud/test?gclid=abc')->headers->get('Location');

        $this->assertSame('/nieuw/test?vast=1', $doel);
    }
}
