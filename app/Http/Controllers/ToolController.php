<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\SiteTool;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $siteId = session('selected_site_id');
        $site = Site::find($siteId);

        $siteTools = SiteTool::where('site_id', $siteId)
            ->with('tool')
            ->orderBy('id')
            ->get();

        return view('tools.index', compact('siteTools', 'site'));
    }
}
