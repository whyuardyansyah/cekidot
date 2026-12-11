<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:255',
        ]);

        $ipKey = 'login:ip:'.$request->ip();
        $userKey = 'login:user:'.Str::lower((string) $request->input('username')).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($ipKey, 10) || RateLimiter::tooManyAttempts($userKey, 5)) {
            $seconds = max(RateLimiter::availableIn($ipKey), RateLimiter::availableIn($userKey));

            return back()->with('error', "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.");
        }

        if (Auth::attempt($request->only('username', 'password'))) {
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                RateLimiter::hit($ipKey, 60);
                RateLimiter::hit($userKey, 60);

                return back()->with('error', 'Akun Anda nonaktif. Hubungi administrator.');
            }

            RateLimiter::clear($ipKey);
            RateLimiter::clear($userKey);
            $request->session()->regenerate();
            $route = $user->isAnggota() ? 'anggota.dashboard' : 'admin.dashboard';

            return redirect()->route($route)->with('success', 'Login berhasil!');
        }

        RateLimiter::hit($ipKey, 60);
        RateLimiter::hit($userKey, 60);

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
