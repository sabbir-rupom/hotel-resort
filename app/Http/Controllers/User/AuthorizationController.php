<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthorizationController extends Controller
{
    protected function checkCodeValidity($user, int $addMin = 2): bool
    {
        if (! $user->ver_code_send_at) {
            return false;
        }

        return ! $user->ver_code_send_at->copy()->addMinutes($addMin)->isPast();
    }

    public function authorizeForm()
    {
        $user = User::findOrFail(auth()->id());
        if (! $user->status) {
            $pageTitle = 'Banned';
            $type = 'ban';
        } elseif (! $user->ev) {
            $type = 'email';
            $pageTitle = 'Verify Email';
            $notifyTemplate = 'EVER_CODE';
        } elseif (! $user->sv) {
            $type = 'sms';
            $pageTitle = 'Verify Mobile Number';
            $notifyTemplate = 'SVER_CODE';
        } else {
            return to_route('user.home');
        }

        if (! $this->checkCodeValidity($user) && ($type !== 'ban')) {
            $user->ver_code = verificationCode(6);
            $user->ver_code_send_at = Carbon::now();
            $user->save();
            notify($user, $notifyTemplate, [
                'code' => $user->ver_code,
            ], [$type]);
        }

        return view('frontend.user.auth.authorization.'.$type, compact('user', 'pageTitle'));
    }

    public function sendVerifyCode($type)
    {
        $user = auth()->user();

        if ($this->checkCodeValidity($user)) {
            $targetTime = $user->ver_code_send_at->copy()->addMinutes(2)->timestamp;
            $delay = max(1, $targetTime - time());
            throw ValidationException::withMessages(['resend' => 'Please try after '.$delay.' seconds']);
        }

        $user->ver_code = verificationCode(6);
        $user->ver_code_send_at = Carbon::now();
        $user->save();

        if ($type === 'email') {
            $notifyTemplate = 'EVER_CODE';
        } else {
            $type = 'sms';
            $notifyTemplate = 'SVER_CODE';
        }

        notify($user, $notifyTemplate, [
            'code' => $user->ver_code,
        ], [$type]);

        $notify[] = ['success', 'Verification code sent successfully'];

        return back()->withNotify($notify);
    }

    public function emailVerification(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = auth()->user();

        if (! $this->checkCodeValidity($user, 10)) {
            throw ValidationException::withMessages(['code' => 'Verification code has expired. Please request a new one.']);
        }

        if (hash_equals((string) $user->ver_code, trim((string) $request->code))) {
            $user->ev = 1;
            $user->ver_code = null;
            $user->ver_code_send_at = null;
            $user->save();

            return to_route('user.home');
        }

        throw ValidationException::withMessages(['code' => 'Verification code didn\'t match!']);
    }

    public function mobileVerification(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = auth()->user();

        if (! $this->checkCodeValidity($user, 10)) {
            throw ValidationException::withMessages(['code' => 'Verification code has expired. Please request a new one.']);
        }

        if (hash_equals((string) $user->ver_code, trim((string) $request->code))) {
            $user->sv = 1;
            $user->ver_code = null;
            $user->ver_code_send_at = null;
            $user->save();

            return to_route('user.home');
        }

        throw ValidationException::withMessages(['code' => 'Verification code didn\'t match!']);
    }
}
