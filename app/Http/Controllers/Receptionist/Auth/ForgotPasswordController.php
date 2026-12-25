<?php

namespace App\Http\Controllers\Receptionist\Auth;

use App\Http\Controllers\Controller;
use App\Models\Receptionist;
use App\Models\ReceptionistPasswordReset;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('receptionist.guest');
    }

    public function showLinkRequestForm()
    {
        $pageTitle = 'Account Recovery';

        return view('receptionist.auth.passwords.email', compact('pageTitle'));
    }

    public function sendResetCodeEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $receptionist = Receptionist::where('email', $request->email)->first();
        if (! $receptionist) {
            return back()->withErrors(['Email Not Available']);
        }

        ReceptionistPasswordReset::where('email', $receptionist->email)->delete();

        $code = verificationCode(6);
        $receptionistPasswordReset = new ReceptionistPasswordReset;
        $receptionistPasswordReset->email = $receptionist->email;
        $receptionistPasswordReset->token = (string) $code;
        $receptionistPasswordReset->status = 0;
        $receptionistPasswordReset->created_at = Carbon::now();
        $receptionistPasswordReset->save();

        $receptionistIpInfo = getIpInfo();
        $receptionistBrowser = osBrowser();
        notify($receptionist, 'PASS_RESET_CODE', [
            'code' => $code,
            'operating_system' => $receptionistBrowser['os_platform'] ?? '',
            'browser' => $receptionistBrowser['browser'] ?? '',
            'ip' => $receptionistIpInfo['ip'] ?? '',
            'time' => $receptionistIpInfo['time'] ?? '',
        ], ['email'], false);

        session()->put('pass_res_mail', $receptionist->email);

        return to_route('receptionist.password.code.verify');
    }

    public function codeVerify()
    {
        $pageTitle = 'Verify Code';
        $email = session()->get('pass_res_mail');
        if (! $email) {
            $notify[] = ['error', 'Oops! session expired'];

            return to_route('receptionist.password.reset')->withNotify($notify);
        }

        return view('receptionist.auth.passwords.code_verify', compact('pageTitle', 'email'));
    }

    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $email = session()->get('pass_res_mail');
        $code = str_replace(' ', '', (string) $request->code);

        $resetToken = ReceptionistPasswordReset::where('email', $email)
            ->where('token', $code)
            ->where('status', 0)
            ->orderByDesc('created_at')
            ->first();

        if (! $resetToken || Carbon::parse($resetToken->created_at)->addMinutes(60)->isPast()) {
            $notify[] = ['error', 'Verification code is invalid or expired'];

            return to_route('receptionist.password.reset')->withNotify($notify);
        }

        $notify[] = ['success', 'You can change your password.'];

        return to_route('receptionist.password.reset.form', $code)->withNotify($notify);
    }
}
