<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::withCount('siteTools')->get();
        return view('admin.tools.index', compact('tools'));
    }

    public function create()
    {
        return view('admin.tools.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'has_qr' => 'boolean',
        ], [
            'name.required' => 'اسم الأداة مطلوب',
        ]);

        Tool::create([
            'name' => $request->name,
            'has_qr' => $request->has('has_qr'),
        ]);

        return redirect()->route('admin.tools.index')
            ->with('success', 'تم إضافة الأداة بنجاح');
    }

    public function edit(Tool $tool)
    {
        return view('admin.tools.edit', compact('tool'));
    }

    public function update(Request $request, Tool $tool)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'has_qr' => 'boolean',
        ], [
            'name.required' => 'اسم الأداة مطلوب',
        ]);

        $tool->update([
            'name' => $request->name,
            'has_qr' => $request->has('has_qr'),
        ]);

        return redirect()->route('admin.tools.index')
            ->with('success', 'تم تحديث الأداة بنجاح');
    }

    public function destroy(Tool $tool)
    {
        $tool->delete();

        return redirect()->route('admin.tools.index')
            ->with('success', 'تم حذف الأداة بنجاح');
    }
}
