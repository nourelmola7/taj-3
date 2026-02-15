<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyWorkforce;
use App\Models\Site;
use App\Models\ToolTransfer;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSites = Site::count();
        $totalUsers = User::count();
        $today = now()->toDateString();

        $sitesWithWorkforce = DailyWorkforce::where('date', $today)->count();
        $totalWorkers = DailyWorkforce::where('date', $today)->sum('workers_count');
        $totalCraftsmen = DailyWorkforce::where('date', $today)->sum('craftsmen_count');
        $pendingTransfers = ToolTransfer::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalSites', 'totalUsers', 'sitesWithWorkforce',
            'totalWorkers', 'totalCraftsmen', 'pendingTransfers'
        ));
    }

    public function workforceReport(Request $request)
    {
        $query = DailyWorkforce::with(['site', 'creator']);

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }
        if ($request->filled('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        $records = $query->orderBy('date', 'desc')->paginate(25);
        $sites = Site::all();

        return view('admin.reports.workforce', compact('records', 'sites'));
    }

    public function transfersReport(Request $request)
    {
        $query = ToolTransfer::with(['fromSite', 'toSite', 'creator', 'items.tool']);

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }
        if ($request->filled('site_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('from_site_id', $request->site_id)
                  ->orWhere('to_site_id', $request->site_id);
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transfers = $query->orderBy('created_at', 'desc')->paginate(25);
        $sites = Site::all();

        return view('admin.reports.transfers', compact('transfers', 'sites'));
    }
}
