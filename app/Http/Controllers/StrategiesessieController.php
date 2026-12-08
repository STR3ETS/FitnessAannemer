<?php

namespace App\Http\Controllers;

use App\Mail\StrategiesessieAanvraag;
use App\Models\Submission;
use App\Services\OdooService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * Landingspagina voor de gratis strategiesessie. Stap 1 is ons eigen formulier (lead naar Odoo,
 * mail naar het team), stap 2 de Google Agenda-afsprakenplanner om een moment te kiezen.
 */
class StrategiesessieController extends Controller
{
    public function show()
    {
        return view('strategiesessie', [
            'c' => config('strategiesessie'),
            'vrij' => self::vrijePlekken(),
            'reviews' => config('reviews'),
        ]);
    }

    /** Vrije plekken deze maand: met de hand vastgezet, of afgeleid van de dag van de maand. */
    public static function vrijePlekken(): int
    {
        $vast = config('strategiesessie.plekken_vrij');
        if ($vast !== null) {
            return (int) $vast;
        }

        $dag = now('Europe/Amsterdam')->day;
        $vrij = 0;
        foreach (config('strategiesessie.afbouw') as $vanafDag => $plekken) {
            if ($dag >= $vanafDag) {
                $vrij = $plekken;
            }
        }

        return $vrij;
    }

    public function submit(Request $request)
    {
        $c = config('strategiesessie');

        $validated = $request->validate([
            'voornaam' => 'required|string|max:120',
            'achternaam' => 'required|string|max:120',
            'telefoon' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'plan' => ['required', 'string', Rule::in($c['plannen'])],
            'budget' => ['required', 'string', Rule::in(array_keys($c['budgetten']))],
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_term' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
        ]);
        $validated = ContactController::metCampagnenaam($validated);
        $validated['naam'] = trim($validated['voornaam'] . ' ' . $validated['achternaam']);
        $budgetLabel = $c['budgetten'][$validated['budget']];

        Submission::create([
            'type' => 'strategiesessie',
            'naam' => $validated['naam'],
            'email' => $validated['email'],
            'telefoon' => $validated['telefoon'],
            'data' => $validated,
        ]);

        try {
            Mail::to(config('mail.to_address', 'info@fitnessaannemer.nl'))
                ->send(new StrategiesessieAanvraag($validated + ['budget_label' => $budgetLabel]));
        } catch (\Exception $e) {
            Log::error('Mail strategiesessie failed: ' . $e->getMessage());
        }

        try {
            $odoo = new OdooService();
            if ($odoo->isConfigured()) {
                $leadId = $odoo->createLead([
                    'naam' => $validated['naam'],
                    'email' => $validated['email'],
                    'telefoon' => $validated['telefoon'],
                    'ruimte_type' => $c['odoo_naam'],
                    'oppervlakte' => '',
                    'bedrijfsnaam' => '',
                    'dienst' => 'Interieur ontwerp en turn key realisatie',
                    'budget' => $validated['budget'],
                    'bericht' => "Aanvraag via de landingspagina strategiesessie.\nPlan: {$validated['plan']}\nBudget: {$budgetLabel}",
                    'utm_source' => $validated['utm_source'] ?? '',
                    'utm_medium' => $validated['utm_medium'] ?? '',
                    'utm_campaign' => $validated['utm_campaign'] ?? '',
                    'utm_term' => $validated['utm_term'] ?? '',
                    'utm_content' => $validated['utm_content'] ?? '',
                ]);
                Log::info("Odoo strategiesessie lead created: #{$leadId}");
            }
        } catch (\Exception $e) {
            Log::error('Odoo strategiesessie lead creation failed: ' . $e->getMessage());
        }

        // Relatief adres: APP_URL op productie is niet het echte domein.
        return response()->json([
            'status' => 'ok',
            'bedankt' => '/bedankt/strategiesessie',
        ]);
    }

    /**
     * Bedankpagina na het formulier: meet de conversie (adres en generate_lead, voor CC en Meta)
     * en toont de afsprakenplanner. Een geboekte afspraak in Google Agenda zelf is niet te meten.
     */
    public function bedankt()
    {
        return view('strategiesessie-bedankt', ['c' => config('strategiesessie')]);
    }
}
