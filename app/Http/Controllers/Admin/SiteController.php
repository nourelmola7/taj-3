<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    public function index()
    {
        $sites = Site::withCount('users')->get();
        return view('admin.sites.index', compact('sites'));
    }

    public function create()
    {
        return view('admin.sites.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ], [
            'name.required' => 'اسم الموقع مطلوب',
        ]);

        Site::create(['name' => $request->name]);

        return redirect()->route('admin.sites.index')
            ->with('success', 'تم إنشاء الموقع بنجاح');
    }

    public function edit(Site $site)
    {
        return view('admin.sites.edit', compact('site'));
    }

    public function update(Request $request, Site $site)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ], [
            'name.required' => 'اسم الموقع مطلوب',
        ]);

        $site->update(['name' => $request->name]);

        return redirect()->route('admin.sites.index')
            ->with('success', 'تم تحديث الموقع بنجاح');
    }

    public function destroy(Site $site)
    {
        DB::beginTransaction();

        try {
            // Cascade delete is handled by foreign keys,
            // but we explicitly delete to be thorough
            $site->dailyWorkforce()->delete();
            
            // Delete transfer items for transfers from/to this site
            $transferIds = $site->outgoingTransfers()->pluck('id')
                ->merge($site->incomingTransfers()->pluck('id'))
                ->unique();
            
            \App\Models\ToolTransferItem::whereIn('transfer_id', $transferIds)->delete();
            
            $site->outgoingTransfers()->delete();
            $site->incomingTransfers()->delete();
            $site->siteTools()->delete();
            $site->users()->detach(); // user_sites pivot
            $site->delete();

            DB::commit();

            // Clear session if this was the selected site
            if (session('selected_site_id') == $site->id) {
                session()->forget(['selected_site_id', 'selected_site_name']);
            }

            return redirect()->route('admin.sites.index')
                ->with('success', 'تم حذف الموقع وجميع البيانات المرتبطة به نهائياً');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء حذف الموقع: ' . $e->getMessage());
        }
    }
}
