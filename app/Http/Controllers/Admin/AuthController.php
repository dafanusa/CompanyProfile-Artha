<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 3;
    private const LOGIN_LOCKOUT_SECONDS = 3600;

    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');
        $username = strtolower(trim($credentials['username']));
        $key = 'admin-login:'.hash('sha256', $username.'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, self::MAX_LOGIN_ATTEMPTS)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Terlalu banyak percobaan login. Coba lagi dalam '.max(1, (int) ceil(RateLimiter::availableIn($key) / 60)).' menit.']);
        }

        $matchedUser = \App\Models\User::whereRaw('LOWER(email) = ?', [$username])->first();

        if (! $matchedUser || ! Auth::attempt(['email' => $matchedUser->email, 'password' => $credentials['password']], $remember)) {
            RateLimiter::hit($key, self::LOGIN_LOCKOUT_SECONDS);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => RateLimiter::tooManyAttempts($key, self::MAX_LOGIN_ATTEMPTS)
                    ? 'Terlalu banyak percobaan login. Coba lagi dalam 60 menit.'
                    : 'Username atau kata sandi tidak sesuai.']);
        }

        $user = Auth::user();
        if (! $user->is_active || ! in_array($user->role, [\App\Models\User::ROLE_SUPER_ADMIN, \App\Models\User::ROLE_ADMIN], true)) {
            Auth::logout();
            RateLimiter::hit($key, self::LOGIN_LOCKOUT_SECONDS);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun Anda tidak diizinkan mengakses panel admin.']);
        }

        $request->session()->regenerate();
        RateLimiter::clear($key);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', 'Anda berhasil keluar dari panel admin.');
    }
}
