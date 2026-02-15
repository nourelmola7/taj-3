<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function select()
    {
        $user = User::find(session('user_id'));

        if ($user->isAdmin()) {
            $sites = Site::all();
        } else {
            $sites = $user->sites;
        }

        // Load today's workforce status for each site
        $today = now()->toDateString();
        foreach ($sites as $site) {
            $site->hasWorkforceToday = $site->dailyWorkforce()
                ->where('date', $today)
                ->exists();
        }

        return view('sites.select', compact('sites'));
    }

    public function choose(Request $request, Site $site)
    {
        $user = User::find(session('user_id'));

        if (!$user->hasAccessToSite($site->id)) {
            abort(403, 'لا يمكنك الوصول لهذا الموقع');
        }

        session(['selected_site_id' => $site->id, 'selected_site_name' => $site->name]);

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        $site = Site::find(session('selected_site_id'));
        $user = User::find(session('user_id'));
        $today = now()->toDateString();

        $workforce = $site->dailyWorkforce()->where('date', $today)->first();
        $toolsCount = $site->siteTools()->sum('quantity');
        $pendingIncoming = $site->incomingTransfers()->where('status', 'pending')->count();
        $pendingOutgoing = $site->outgoingTransfers()->where('status', 'pending')->count();

        return view('sites.dashboard', compact('site', 'user', 'workforce', 'toolsCount', 'pendingIncoming', 'pendingOutgoing'));
    }
}
