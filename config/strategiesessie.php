<?php

// Landingspagina /strategiesessie (mockup van Colin, december 2026). Voor ondernemers met een groot
// budget en voor bezoekers uit specifieke advertenties.
return [

    // Schaarstebalk bovenaan de pagina. Het aantal vrije plekken loopt elke maand vanzelf af
    // (Colin, 8 december 2026): 'afbouw' is "vanaf dag van de maand => vrije plekken".
    // Zet 'plekken_vrij' op een getal om het met de hand vast te zetten.
    'trajecten_per_maand' => 3,
    'plekken_vrij' => null,
    'afbouw' => [1 => 3, 3 => 2, 7 => 1],

    // Ondergrens van het budget. Staat in de kop, onder de knop, in de criteria en in de budgetkeuze.
    'budgetgrens_kort' => '€150K',
    'budgetgrens' => '€150.000',

    // Budgetkeuze in het formulier: waarde (gaat zo naar Odoo, zie OdooService::parseBudget) => label.
    'budgetten' => [
        '150.000 - 250.000' => '€150.000 – €250.000',
        '250.000 - 500.000' => '€250.000 – €500.000',
        '> 500.000' => 'Meer dan €500.000',
        '< 150.000' => 'Onder €150.000',
    ],

    'plannen' => ['Nieuwe gym openen', 'Bestaande gym renoveren', '2e locatie openen'],

    // Google Agenda-afsprakenplanner (boekingspagina). Zolang deze leeg is, krijgt de bezoeker na het
    // formulier te horen dat we bellen om een moment te plannen.
    // Stijn, 8 december 2026: https://calendar.app.google/Ug4Gq5nmULWZ1Sjx7 (met ?gv=true is het de embedversie).
    'agenda_url' => 'https://calendar.google.com/calendar/appointments/schedules/AcZssZ23PUZM7O6-DOn_9q9OuEZvwTKJ53__bHwHhDhff0OvKpzyMAdzNTky50GzNIUxkl2PUpnq8hkz?gv=true',

    // Video bovenaan (verborgen YouTube-video, hoge resolutie).
    'vsl_youtube_id' => 'Ws7YIJjgXpA',

    // Waarde van de conversie in generate_lead (zelfde als een turnkey-aanvraag via het adviesgesprek).
    'conversiewaarde' => 100,

    // Naam van de lead in Odoo: "<odoo_naam> - <naam>".
    'odoo_naam' => 'Website Strategiesessie',
];
