<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ResetPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showResetForm(Request $request, $token = null)
    {
        $email = session('fpass_email');
        $token = session()->has('token') ? session('token') : $token;
        $reset = PasswordReset::where('token', $token)
            ->where('email', $email)
            ->orderByDesc('created_at')
            ->first();

        if (! $reset || Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
            $notify[] = ['error', 'Invalid or expired token'];

            return to_route('user.password.request')->withNotify($notify);
        }

        return view('frontend.user.auth.passwords.reset', [
            'token' => $token,
            'email' => $email,
            'pageTitle' => 'Reset Password',
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate($this->rules());

        $reset = PasswordReset::where('email', $request->email)
            ->where('token', $request->token)
            ->orderByDesc('created_at')
            ->first();

        if (! $reset || Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
            $notify[] = ['error', 'Invalid or expired verification code'];

            return to_route('user.login')->withNotify($notify);
        }

        $user = User::where('email', $reset->email)->first();
        if (! $user) {
            $notify[] = ['error', 'Account not found'];

            return to_route('user.login')->withNotify($notify);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        PasswordReset::where('email', $user->email)->delete();
        session()->forget(['fpass_email', 'pass_res_mail']);

        $userIpInfo = getIpInfo();
        $userBrowser = osBrowser();
        notify($user, 'PASS_RESET_DONE', [
            'operating_system' => $userBrowser['os_platform'] ?? '',
            'browser' => $userBrowser['browser'] ?? '',
            'ip' => $userIpInfo['ip'] ?? '',
            'time' => $userIpInfo['time'] ?? '',
        ], ['email']);

        $notify[] = ['success', 'Password changed successfully'];

        return to_route('user.login')->withNotify($notify);
    }

    protected function rules(): array
    {
        $passwordValidation = Password::min(6);
        if (gs()->secure_password ?? false) {
            $passwordValidation = $passwordValidation->mixedCase()->numbers()->symbols()->uncompromised();
        }

        return [
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', $passwordValidation],
        ];
    }
}
