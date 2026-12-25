<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showLinkRequestForm()
    {
        $pageTitle = 'Password Reset';

        return view('frontend.user.auth.passwords.email', compact('pageTitle'));
    }

    public function sendResetCodeEmail(Request $request)
    {
        $request->validate([
            'value' => 'required|string',
        ]);

        $input = trim((string) $request->input('value'));
        $fieldType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($fieldType, $input)->first();

        if (! $user) {
            $notify[] = ['error', 'Couldn\'t find any account with this information'];

            return back()->withNotify($notify);
        }

        PasswordReset::where('email', $user->email)->delete();
        $code = verificationCode(6);
        $password = new PasswordReset;
        $password->email = $user->email;
        $password->token = (string) $code;
        $password->created_at = Carbon::now();
        $password->save();

        $userIpInfo = getIpInfo();
        $userBrowserInfo = osBrowser();
        notify($user, 'PASS_RESET_CODE', [
            'code' => $code,
            'operating_system' => $userBrowserInfo['os_platform'] ?? '',
            'browser' => $userBrowserInfo['browser'] ?? '',
            'ip' => $userIpInfo['ip'] ?? '',
            'time' => $userIpInfo['time'] ?? '',
        ], ['email']);

        session()->put('pass_res_mail', $user->email);
        $notify[] = ['success', 'Password reset email sent successfully'];

        return to_route('user.password.code.verify')->withNotify($notify);
    }

    public function codeVerify()
    {
        $pageTitle = 'Account Recovery';
        $email = session()->get('pass_res_mail');
        if (! $email) {
            $notify[] = ['error', 'Oops! session expired'];

            return to_route('user.password.request')->withNotify($notify);
        }

        return view('frontend.user.auth.passwords.code_verify', compact('pageTitle', 'email'));
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'email' => 'required|email',
        ], [
            'email.required' => __('User email not found'),
            'code.required' => __('Verification code not found'),
        ]);

        $code = str_replace(' ', '', (string) $request->code);
        $reset = PasswordReset::where('token', $code)
            ->where('email', $request->email)
            ->orderByDesc('created_at')
            ->first();

        if (! $reset || Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
            $notify[] = ['error', 'Verification code is invalid or expired'];

            return to_route('user.password.request')->withNotify($notify);
        }

        $notify[] = ['success', 'You can change your password.'];
        session()->put('fpass_email', $request->email);

        return to_route('user.password.reset', $code)->withNotify($notify);
    }
}
