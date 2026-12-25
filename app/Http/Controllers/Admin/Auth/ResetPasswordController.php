<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminPasswordReset;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin.guest');
    }

    public function showResetForm(Request $request, $token)
    {
        $pageTitle = 'Account Recovery';
        $email = session()->get('pass_res_mail');
        $resetToken = AdminPasswordReset::where('token', $token)
            ->when($email, fn ($q) => $q->where('email', $email))
            ->where('status', 0)
            ->orderByDesc('created_at')
            ->first();

        if (! $resetToken || Carbon::parse($resetToken->created_at)->addMinutes(60)->isPast()) {
            $notify[] = ['error', 'Verification code mismatch or expired'];

            return to_route('admin.password.reset')->withNotify($notify);
        }

        $email = $resetToken->email;

        return view('admin.auth.passwords.reset', compact('pageTitle', 'email', 'token'));
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|confirmed|min:8',
        ]);

        $reset = AdminPasswordReset::where('email', $request->email)
            ->where('token', $request->token)
            ->where('status', 0)
            ->orderByDesc('created_at')
            ->first();

        if (! $reset || Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
            $notify[] = ['error', 'Invalid or expired code'];

            return to_route('admin.login')->withNotify($notify);
        }

        $user = Admin::where('email', $reset->email)->first();
        if (! $user) {
            $notify[] = ['error', 'Account not found'];

            return to_route('admin.login')->withNotify($notify);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        AdminPasswordReset::where('email', $user->email)->delete();
        session()->forget('pass_res_mail');

        $userIpInfo = getIpInfo();
        $userBrowser = osBrowser();
        notify($user, 'PASS_RESET_DONE', [
            'operating_system' => $userBrowser['os_platform'] ?? '',
            'browser' => $userBrowser['browser'] ?? '',
            'ip' => $userIpInfo['ip'] ?? '',
            'time' => $userIpInfo['time'] ?? '',
        ], ['email'], false);

        $notify[] = ['success', 'Password changed'];

        return to_route('admin.login')->withNotify($notify);
    }
}
