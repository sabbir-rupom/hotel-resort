<?php

namespace App\Http\Controllers\Gateway\Paypal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use App\Models\Deposit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProcessController extends Controller
{
    public static function process($deposit)
    {
        $basic = gs();
        $paypalAcc = json_decode((string) $deposit->gatewayCurrency()?->gateway_parameters);
        $val['cmd'] = '_xclick';
        $val['business'] = trim((string) ($paypalAcc->paypal_email ?? ''));
        $val['cbt'] = $basic->site_name ?? config('app.name');
        $val['currency_code'] = (string) $deposit->method_currency;
        $val['quantity'] = 1;
        $val['item_name'] = 'Payment To '.($basic->site_name ?? config('app.name')).' Account';
        $val['custom'] = (string) $deposit->trx;
        $val['amount'] = round((float) $deposit->final_amo, 2);
        $val['return'] = route(gatewayRedirectUrl(true));
        $val['cancel_return'] = route(gatewayRedirectUrl());
        $val['notify_url'] = route('ipn.'.$deposit->gateway->alias);

        $isSandbox = ! empty($paypalAcc->sandbox);
        $send['val'] = $val;
        $send['view'] = 'user.payment.redirect';
        $send['method'] = 'post';
        $send['url'] = $isSandbox
            ? 'https://www.sandbox.paypal.com/cgi-bin/webscr'
            : 'https://www.paypal.com/cgi-bin/webscr';

        return json_encode($send);
    }

    public function ipn(Request $request)
    {
        $myPost = $request->post();
        if (empty($myPost['custom'])) {
            return response('Missing transaction reference', 400);
        }

        $deposit = Deposit::where('trx', $myPost['custom'])->orderByDesc('id')->first();
        if (! $deposit) {
            return response('Deposit not found', 404);
        }

        $paypalAcc = json_decode((string) $deposit->gatewayCurrency()?->gateway_parameters);
        $isSandbox = ! empty($paypalAcc->sandbox);
        $verifyUrl = $isSandbox
            ? 'https://ipnpb.sandbox.paypal.com/cgi-bin/webscr'
            : 'https://ipnpb.paypal.com/cgi-bin/webscr';

        $verifyResponse = Http::asForm()->timeout(15)->post($verifyUrl, array_merge(['cmd' => '_notify-validate'], $myPost));

        if (trim($verifyResponse->body()) !== 'VERIFIED') {
            return response('IPN verification failed', 400);
        }

        $deposit->detail = $myPost;
        $deposit->save();

        $expectedEmail = strtolower(trim((string) ($paypalAcc->paypal_email ?? '')));
        $receivedEmail = strtolower(trim((string) ($myPost['receiver_email'] ?? $myPost['business'] ?? '')));
        $paymentStatus = (string) ($myPost['payment_status'] ?? '');
        $currency = strtoupper((string) ($myPost['mc_currency'] ?? ''));
        $gross = round((float) ($myPost['mc_gross'] ?? 0), 2);

        if (
            $paymentStatus === 'Completed'
            && $expectedEmail !== ''
            && $receivedEmail === $expectedEmail
            && $currency === strtoupper((string) $deposit->method_currency)
            && abs($gross - round((float) $deposit->final_amo, 2)) < 0.01
            && (int) $deposit->status === 0
        ) {
            PaymentController::userDataUpdate($deposit);
        }

        return response('OK', 200);
    }
}
