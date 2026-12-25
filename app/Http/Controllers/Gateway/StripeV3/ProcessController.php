<?php

namespace App\Http\Controllers\Gateway\StripeV3;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use App\Models\Deposit;
use App\Models\GatewayCurrency;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;
use Stripe\StripeClient;
use Stripe\Webhook;

class ProcessController extends Controller
{
    public static function process($deposit)
    {
        $gatewayCurrency = $deposit->gatewayCurrency();
        $stripeAcc = json_decode((string) $gatewayCurrency?->gateway_parameters);
        $general = gs();

        if (! $stripeAcc || empty($stripeAcc->secret_key)) {
            return json_encode([
                'error' => true,
                'message' => 'Stripe gateway is not properly configured.',
            ]);
        }

        try {
            $stripe = new StripeClient($stripeAcc->secret_key);
            $session = $stripe->checkout->sessions->create([
                'mode' => 'payment',
                'client_reference_id' => $deposit->trx,
                'line_items' => [[
                    'price_data' => [
                        'currency' => strtolower((string) $deposit->method_currency),
                        'unit_amount' => (int) round((float) $deposit->final_amo * 100),
                        'product_data' => [
                            'name' => ($general->site_name ?? config('app.name')).' - Booking Payment',
                            'description' => 'Payment for transaction '.$deposit->trx,
                        ],
                    ],
                    'quantity' => 1,
                ]],
                'cancel_url' => route(gatewayRedirectUrl()),
                'success_url' => route('ipn.'.$deposit->gateway->alias).'?session_id={CHECKOUT_SESSION_ID}',
            ]);
        } catch (\Throwable $e) {
            return json_encode([
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }

        $deposit->btc_wallet = $session->id;
        $deposit->save();

        return json_encode([
            'redirect' => true,
            'redirect_url' => $session->url,
        ]);
    }

    public function ipn(Request $request)
    {
        // Return-URL Checkout Session verification flow
        if ($request->filled('session_id')) {
            $sessionId = (string) $request->query('session_id');
            $deposit = Deposit::where('btc_wallet', $sessionId)->orderByDesc('id')->first();

            if (! $deposit) {
                $notify[] = ['error', 'Payment session not found'];

                return to_route(gatewayRedirectUrl())->withNotify($notify);
            }

            if ((int) $deposit->status === 1) {
                $notify[] = ['success', 'Payment captured successfully'];

                return to_route(gatewayRedirectUrl(true))->withNotify($notify);
            }

            $stripeAcc = json_decode((string) $deposit->gatewayCurrency()?->gateway_parameters);
            if (! $stripeAcc || empty($stripeAcc->secret_key)) {
                $notify[] = ['error', 'Stripe configuration missing'];

                return to_route(gatewayRedirectUrl())->withNotify($notify);
            }

            try {
                $stripe = new StripeClient($stripeAcc->secret_key);
                $session = $stripe->checkout->sessions->retrieve($sessionId);

                if ($session->payment_status === 'paid') {
                    PaymentController::userDataUpdate($deposit);
                    $notify[] = ['success', 'Payment captured successfully'];

                    return to_route(gatewayRedirectUrl(true))->withNotify($notify);
                }
            } catch (\Throwable $e) {
                $notify[] = ['error', $e->getMessage()];

                return to_route(gatewayRedirectUrl())->withNotify($notify);
            }

            $notify[] = ['error', 'Payment was not completed'];

            return to_route(gatewayRedirectUrl())->withNotify($notify);
        }

        // Stripe Webhook verification flow
        $stripeCurrency = GatewayCurrency::where('gateway_alias', 'StripeV3')->orderByDesc('id')->first();
        $gatewayParameter = json_decode((string) $stripeCurrency?->gateway_parameters);

        if (! $gatewayParameter || empty($gatewayParameter->end_point)) {
            return response('Gateway not configured', 400);
        }

        $payload = $request->getContent();
        $sigHeader = (string) $request->header('Stripe-Signature', '');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $gatewayParameter->end_point);
        } catch (\UnexpectedValueException|SignatureVerificationException) {
            return response('Invalid webhook signature', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $deposit = Deposit::where('btc_wallet', $session->id)->orderByDesc('id')->first();

            if ($deposit && (int) $deposit->status === 0 && ($session->payment_status ?? '') === 'paid') {
                PaymentController::userDataUpdate($deposit);
            }
        }

        return response('OK', 200);
    }
}
