<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiteSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('selected_site_id')) {
            return redirect()->route('sites.select');
        }

        $site = \App\Models\Site::find(session('selected_site_id'));
        if (!$site) {
            session()->forget('selected_site_id');
            return redirect()->route('sites.select');
        }

        view()->share('selectedSite', $site);
        $request->merge(['selectedSite' => $site]);

        return $next($request);
    }
}
