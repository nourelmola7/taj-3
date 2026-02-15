<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('sites')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $sites = Site::all();
        return view('admin.users.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'pin' => 'required|string|size:4',
            'role' => 'required|in:admin,site_manager',
            'sites' => 'array',
            'sites.*' => 'exists:sites,id',
        ], [
            'username.required' => 'اسم المستخدم مطلوب',
            'username.unique' => 'اسم المستخدم مستخدم مسبقاً',
            'pin.required' => 'رمز الدخول مطلوب',
            'pin.size' => 'رمز الدخول يجب أن يكون 4 أرقام',
            'role.required' => 'الدور مطلوب',
        ]);

        $user = User::create([
            'username' => $request->username,
            'pin_hash' => Hash::make($request->pin),
            'role' => $request->role,
            'is_active' => true,
        ]);

        if ($request->has('sites')) {
            $user->sites()->sync($request->sites);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'تم إنشاء المستخدم بنجاح');
    }

    public function edit(User $user)
    {
        $sites = Site::all();
        $userSites = $user->sites->pluck('id')->toArray();
        return view('admin.users.edit', compact('user', 'sites', 'userSites'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'role' => 'required|in:admin,site_manager',
            'is_active' => 'boolean',
            'sites' => 'array',
            'sites.*' => 'exists:sites,id',
        ], [
            'username.required' => 'اسم المستخدم مطلوب',
            'username.unique' => 'اسم المستخدم مستخدم مسبقاً',
            'role.required' => 'الدور مطلوب',
        ]);

        $user->update([
            'username' => $request->username,
            'role' => $request->role,
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->has('sites')) {
            $user->sites()->sync($request->sites);
        } else {
            $user->sites()->detach();
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'تم تحديث المستخدم بنجاح');
    }

    public function resetPin(Request $request, User $user)
    {
        $request->validate([
            'pin' => 'required|string|size:4',
        ], [
            'pin.required' => 'رمز الدخول الجديد مطلوب',
            'pin.size' => 'رمز الدخول يجب أن يكون 4 أرقام',
        ]);

        $user->update([
            'pin_hash' => Hash::make($request->pin),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'تم إعادة تعيين رمز الدخول بنجاح');
    }
}
