<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user_id')) {
            return redirect()->route('sites.select');
        }
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->pin, $user->pin_hash)) {
            return back()->with('error', 'اسم المستخدم أو رمز الدخول غير صحيح');
        }

        if (!$user->is_active) {
            return back()->with('error', 'الحساب غير نشط. تواصل مع المسؤول');
        }

        session([
            'user_id' => $user->id,
            'user_role' => $user->role,
            'username' => $user->username,
        ]);

        session()->regenerate();

        return redirect()->route('sites.select');
    }

    public function logout(Request $request)
    {
        session()->flush();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }
}
