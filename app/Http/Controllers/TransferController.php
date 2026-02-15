<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransferRequest;
use App\Models\Site;
use App\Models\SiteTool;
use App\Models\Tool;
use App\Models\ToolTransfer;
use App\Models\ToolTransferItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function index()
    {
        $siteId = session('selected_site_id');
        $site = Site::find($siteId);
        $user = User::find(session('user_id'));

        $incoming = ToolTransfer::where('to_site_id', $siteId)
            ->where('status', 'pending')
            ->with(['fromSite', 'creator', 'items.tool'])
            ->latest()
            ->get();

        $outgoing = ToolTransfer::where('from_site_id', $siteId)
            ->with(['toSite', 'creator', 'items.tool'])
            ->latest()
            ->take(20)
            ->get();

        return view('transfers.index', compact('site', 'incoming', 'outgoing'));
    }

    public function create()
    {
        $siteId = session('selected_site_id');
        $user = User::find(session('user_id'));
        $site = Site::find($siteId);

        // Get other sites to transfer to
        if ($user->isAdmin()) {
            $otherSites = Site::where('id', '!=', $siteId)->get();
        } else {
            $otherSites = $user->sites()->where('sites.id', '!=', $siteId)->get();
        }

        // Get tools available at this site
        $siteTools = SiteTool::where('site_id', $siteId)
            ->where('quantity', '>', 0)
            ->with('tool')
            ->get();

        return view('transfers.create', compact('site', 'otherSites', 'siteTools'));
    }

    public function store(TransferRequest $request)
    {
        $siteId = session('selected_site_id');
        $userId = session('user_id');

        // Validate that to_site is different from current
        if ($request->to_site_id == $siteId) {
            return back()->with('error', 'لا يمكن التحويل لنفس الموقع');
        }

        DB::beginTransaction();

        try {
            // Create transfer
            $transfer = ToolTransfer::create([
                'from_site_id' => $siteId,
                'to_site_id' => $request->to_site_id,
                'status' => 'pending',
                'created_by' => $userId,
            ]);

            foreach ($request->items as $item) {
                // Validate stock availability
                $siteTool = SiteTool::where('site_id', $siteId)
                    ->where('tool_id', $item['tool_id'])
                    ->first();

                if (!$siteTool || $siteTool->quantity < $item['quantity']) {
                    DB::rollBack();
                    return back()->with('error', 'الكمية المطلوبة غير متوفرة');
                }

                // Create transfer item
                ToolTransferItem::create([
                    'transfer_id' => $transfer->id,
                    'tool_id' => $item['tool_id'],
                    'quantity' => $item['quantity'],
                ]);

                // Deduct from source site
                $siteTool->decrement('quantity', $item['quantity']);
            }

            DB::commit();

            return redirect()->route('transfers.index')
                ->with('success', 'تم إنشاء التحويل بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء إنشاء التحويل');
        }
    }

    public function receive(ToolTransfer $transfer)
    {
        $siteId = session('selected_site_id');

        if ($transfer->to_site_id != $siteId) {
            abort(403, 'غير مصرح');
        }

        if (!$transfer->isPending()) {
            return back()->with('error', 'هذا التحويل تم استلامه مسبقاً');
        }

        DB::beginTransaction();

        try {
            foreach ($transfer->items as $item) {
                // Add to destination site
                $siteTool = SiteTool::firstOrCreate(
                    [
                        'site_id' => $siteId,
                        'tool_id' => $item->tool_id,
                    ],
                    [
                        'quantity' => 0,
                        'status' => 'available',
                    ]
                );

                $siteTool->increment('quantity', $item->quantity);
            }

            $transfer->update([
                'status' => 'received',
                'received_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('transfers.index')
                ->with('success', 'تم استلام التحويل بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء استلام التحويل');
        }
    }
}
