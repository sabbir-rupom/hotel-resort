<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin.guest')->except('logout');
    }

    public function showLoginForm()
    {
        $pageTitle = 'Admin Login';

        return view('admin.auth.login', compact('pageTitle'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim((string) $request->username);
        $loginField = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $throttleKey = 'admin-login:'.Str::lower($login).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'username' => [trans('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)])],
            ]);
        }

        if (! Auth::guard('admin')->attempt(
            [$loginField => $login, 'password' => $request->password],
            $request->boolean('remember')
        )) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'username' => [trans('auth.failed')],
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return to_route('admin.dashboard');
    }

    public function demoLogin(Request $request)
    {
        abort_unless((bool) config('app.demo'), 404);

        $admin = Admin::where('status', 1)->first() ?? Admin::first();
        abort_unless($admin !== null, 404);

        Auth::guard('admin')->login($admin, true);
        $request->session()->regenerate();

        return to_route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login');
    }
}
