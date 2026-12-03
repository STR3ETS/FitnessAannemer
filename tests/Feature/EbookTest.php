<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_elke_ebookpagina_laadt_en_wijst_naar_een_bestaande_pdf(): void
    {
        $this->withoutVite();
        Http::fake();

        foreach (['starten-sportschool', 'pilates', 'lease', 'break-even', 'endure-club'] as $slug) {
            $html = $this->get("/ebooks/$slug")->assertOk()->getContent();

            $this->assertMatchesRegularExpression('~data-pdf="[^"]*/(EBook_[A-Za-z_]+\.pdf)"~', $html);
            preg_match('~data-pdf="[^"]*/(EBook_[A-Za-z_]+\.pdf)"~', $html, $m);
            $this->assertFileExists(public_path($m[1]), "pdf van $slug ontbreekt");
        }
    }
}
