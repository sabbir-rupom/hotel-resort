<?php

namespace App\Http\Controllers\Receptionist\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('receptionist.guest')->except('logout');
    }

    public function showLoginForm()
    {
        $pageTitle = 'Receptionist Login';

        return view('receptionist.auth.login', compact('pageTitle'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (! verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];

            return back()->withNotify($notify);
        }

        $throttleKey = 'receptionist-login:'.Str::lower((string) $request->username).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'username' => [trans('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)])],
            ]);
        }

        if (! Auth::guard('receptionist')->attempt(
            ['username' => $request->username, 'password' => $request->password, 'status' => 1],
            $request->boolean('remember')
        )) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'username' => [trans('auth.failed')],
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return to_route('receptionist.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('receptionist')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('receptionist.login');
    }
}
