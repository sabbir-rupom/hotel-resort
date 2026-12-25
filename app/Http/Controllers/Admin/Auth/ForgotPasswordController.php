<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminPasswordReset;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin.guest');
    }

    public function showLinkRequestForm()
    {
        $pageTitle = 'Account Recovery';

        return view('admin.auth.passwords.email', compact('pageTitle'));
    }

    public function sendResetCodeEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $admin = Admin::where('email', $request->email)->first();
        if (! $admin) {
            return back()->withErrors(['Email Not Available']);
        }

        AdminPasswordReset::where('email', $admin->email)->delete();

        $code = verificationCode(6);
        $adminPasswordReset = new AdminPasswordReset;
        $adminPasswordReset->email = $admin->email;
        $adminPasswordReset->token = (string) $code;
        $adminPasswordReset->status = 0;
        $adminPasswordReset->created_at = Carbon::now();
        $adminPasswordReset->save();

        $adminIpInfo = getIpInfo();
        $adminBrowser = osBrowser();
        notify($admin, 'PASS_RESET_CODE', [
            'code' => $code,
            'operating_system' => $adminBrowser['os_platform'] ?? '',
            'browser' => $adminBrowser['browser'] ?? '',
            'ip' => $adminIpInfo['ip'] ?? '',
            'time' => $adminIpInfo['time'] ?? '',
        ], ['email'], false);

        session()->put('pass_res_mail', $admin->email);

        return to_route('admin.password.code.verify');
    }

    public function codeVerify()
    {
        $pageTitle = 'Verify Code';
        $email = session()->get('pass_res_mail');
        if (! $email) {
            $notify[] = ['error', 'Oops! session expired'];

            return to_route('admin.password.reset')->withNotify($notify);
        }

        return view('admin.auth.passwords.code_verify', compact('pageTitle', 'email'));
    }

    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $email = session()->get('pass_res_mail');
        $code = str_replace(' ', '', (string) $request->code);

        $resetToken = AdminPasswordReset::where('email', $email)
            ->where('token', $code)
            ->where('status', 0)
            ->orderByDesc('created_at')
            ->first();

        if (! $resetToken || Carbon::parse($resetToken->created_at)->addMinutes(60)->isPast()) {
            $notify[] = ['error', 'Verification code is invalid or expired'];

            return to_route('admin.password.reset')->withNotify($notify);
        }

        $notify[] = ['success', 'You can change your password.'];

        return to_route('admin.password.reset.form', $code)->withNotify($notify);
    }
}
