<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticatePin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::find(session('user_id'));

        if (!$user || !$user->is_active) {
            session()->flush();
            return redirect()->route('login')->with('error', 'الحساب غير نشط أو غير موجود');
        }

        // Share user with all views
        view()->share('authUser', $user);
        $request->merge(['authUser' => $user]);

        return $next($request);
    }
}
