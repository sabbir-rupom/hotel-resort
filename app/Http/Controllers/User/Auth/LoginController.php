<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('frontend.user.auth.login');
    }

    public function login(Request $request)
    {
        $login = trim((string) $request->input('username', ''));
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $request->merge([$fieldType => $login]);

        $request->validate([
            $fieldType => 'required|string',
            'password' => 'required|string',
        ]);

        if (! verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];

            return back()->withNotify($notify);
        }

        $throttleKey = 'user-login:'.Str::lower($login).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'username' => [trans('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)])],
            ]);
        }

        if (! Auth::guard('web')->attempt([$fieldType => $login, 'password' => $request->password], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'username' => [trans('auth.failed')],
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return $this->authenticated($request, Auth::guard('web')->user());
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $notify[] = ['success', 'You have been logged out.'];

        return to_route('user.login')->withNotify($notify);
    }

    protected function authenticated(Request $request, $user)
    {
        if ((int) $user->status === 0) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $notify[] = ['error', 'Your account deactivated.'];

            return to_route('user.login')->withNotify($notify);
        }

        $ip = getRealIP();
        $exist = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin;
        if ($exist) {
            $userLogin->longitude = $exist->longitude;
            $userLogin->latitude = $exist->latitude;
            $userLogin->city = $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country = $exist->country;
        } else {
            $info = getIpInfo();
            $userLogin->longitude = implode(',', (array) ($info['long'] ?? []));
            $userLogin->latitude = implode(',', (array) ($info['lat'] ?? []));
            $userLogin->city = implode(',', (array) ($info['city'] ?? []));
            $userLogin->country_code = implode(',', (array) ($info['code'] ?? []));
            $userLogin->country = implode(',', (array) ($info['country'] ?? []));
        }

        $userAgent = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip = $ip;
        $userLogin->browser = $userAgent['browser'] ?? '';
        $userLogin->os = $userAgent['os_platform'] ?? '';
        $userLogin->save();

        $url = session()->pull('BOOKING_REQUEST');
        if (is_string($url) && str_starts_with($url, url('/'))) {
            return redirect($url);
        }

        return to_route('user.home');
    }
}
