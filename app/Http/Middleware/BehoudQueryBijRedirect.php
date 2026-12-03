<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Een 301 van een oude naar een nieuwe URL neemt de query mee. Zonder dat raakt een
 * advertentie die op een oude URL landt haar klik-id (gclid) en utm-tags kwijt.
 */
class BehoudQueryBijRedirect
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $query = $request->server->get('QUERY_STRING');

        if ($query
            && $request->isMethod('GET')
            && $response instanceof RedirectResponse
            && $response->getStatusCode() === 301
            && ! str_contains($response->getTargetUrl(), '?')
        ) {
            $response->setTargetUrl($response->getTargetUrl().'?'.$query);
        }

        return $response;
    }
}
