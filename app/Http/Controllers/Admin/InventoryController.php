<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\SiteTool;
use App\Models\Tool;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $sites = Site::all();
        $selectedSiteId = $request->get('site_id');

        $siteTools = collect();
        $selectedSite = null;

        if ($selectedSiteId) {
            $selectedSite = Site::find($selectedSiteId);
            $siteTools = SiteTool::where('site_id', $selectedSiteId)
                ->with('tool')
                ->get();
        }

        $allTools = Tool::all();

        return view('admin.inventory.index', compact('sites', 'siteTools', 'selectedSite', 'allTools', 'selectedSiteId'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_id' => 'required|exists:sites,id',
            'tool_id' => 'required|exists:tools,id',
            'quantity' => 'required|integer|min:0',
        ], [
            'site_id.required' => 'الموقع مطلوب',
            'tool_id.required' => 'الأداة مطلوبة',
            'quantity.required' => 'الكمية مطلوبة',
            'quantity.min' => 'الكمية يجب أن تكون 0 أو أكثر',
        ]);

        SiteTool::updateOrCreate(
            [
                'site_id' => $request->site_id,
                'tool_id' => $request->tool_id,
            ],
            [
                'quantity' => $request->quantity,
                'status' => 'available',
            ]
        );

        return redirect()->route('admin.inventory.index', ['site_id' => $request->site_id])
            ->with('success', 'تم تحديث المخزون بنجاح');
    }
}
