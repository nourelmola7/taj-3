<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkforceRequest;
use App\Models\DailyWorkforce;
use App\Models\Site;
use Illuminate\Http\Request;

class WorkforceController extends Controller
{
    public function index()
    {
        $siteId = session('selected_site_id');
        $today = now()->toDateString();

        $workforce = DailyWorkforce::where('site_id', $siteId)
            ->where('date', $today)
            ->first();

        $site = Site::find($siteId);

        return view('workforce.index', compact('workforce', 'site'));
    }

    public function store(WorkforceRequest $request)
    {
        $siteId = session('selected_site_id');
        $today = now()->toDateString();

        $workforce = DailyWorkforce::updateOrCreate(
            [
                'site_id' => $siteId,
                'date' => $today,
            ],
            [
                'workers_count' => $request->workers_count,
                'craftsmen_count' => $request->craftsmen_count,
                'created_by' => session('user_id'),
            ]
        );

        return redirect()->route('workforce.index')
            ->with('success', 'تم حفظ بيانات العمالة بنجاح');
    }
}
