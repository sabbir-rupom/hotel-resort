<?php

namespace App\Http\Controllers\Gateway\PaypalSdk;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use App\Http\Controllers\Gateway\PaypalSdk\Core\PayPalHttpClient;
use App\Http\Controllers\Gateway\PaypalSdk\Core\ProductionEnvironment;
use App\Http\Controllers\Gateway\PaypalSdk\Core\SandboxEnvironment;
use App\Http\Controllers\Gateway\PaypalSdk\Orders\OrdersCaptureRequest;
use App\Http\Controllers\Gateway\PaypalSdk\Orders\OrdersCreateRequest;
use App\Http\Controllers\Gateway\PaypalSdk\PayPalHttp\HttpException;
use App\Models\Deposit;
use Illuminate\Http\Request;

class ProcessController extends Controller
{
    public static function process($deposit)
    {
        $paypalAcc = json_decode((string) $deposit->gatewayCurrency()?->gateway_parameters);

        if (! $paypalAcc || empty($paypalAcc->clientId) || empty($paypalAcc->clientSecret)) {
            return json_encode([
                'error' => true,
                'message' => 'PayPal SDK credentials are not configured.',
            ]);
        }

        $environment = ! empty($paypalAcc->sandbox)
            ? new SandboxEnvironment($paypalAcc->clientId, $paypalAcc->clientSecret)
            : new ProductionEnvironment($paypalAcc->clientId, $paypalAcc->clientSecret);

        $client = new PayPalHttpClient($environment);
        $request = new OrdersCreateRequest;
        $request->prefer('return=representation');
        $request->body = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'reference_id' => $deposit->trx,
                'amount' => [
                    'value' => number_format((float) $deposit->final_amo, 2, '.', ''),
                    'currency_code' => strtoupper((string) $deposit->method_currency),
                ],
            ]],
            'application_context' => [
                'cancel_url' => route(gatewayRedirectUrl()),
                'return_url' => route('ipn.'.$deposit->gateway->alias),
            ],
        ];

        try {
            $response = $client->execute($request);
            $deposit->btc_wallet = $response->result->id;
            $deposit->save();

            $approveLink = collect($response->result->links ?? [])->firstWhere('rel', 'approve');
            if (! $approveLink || empty($approveLink->href)) {
                throw new \RuntimeException('PayPal approval link not returned');
            }

            return json_encode([
                'redirect' => true,
                'redirect_url' => $approveLink->href,
            ]);
        } catch (HttpException|\Throwable) {
            return json_encode([
                'error' => true,
                'message' => 'Failed to process with PayPal API',
            ]);
        }
    }

    public function ipn(Request $request)
    {
        $token = (string) $request->query('token', '');
        if ($token === '') {
            $notify[] = ['error', 'Invalid PayPal payment token'];

            return to_route(gatewayRedirectUrl())->withNotify($notify);
        }

        try {
            $deposit = Deposit::where('btc_wallet', $token)->where('status', 0)->firstOrFail();
            $paypalAcc = json_decode((string) $deposit->gatewayCurrency()?->gateway_parameters);

            $environment = ! empty($paypalAcc->sandbox)
                ? new SandboxEnvironment($paypalAcc->clientId, $paypalAcc->clientSecret)
                : new ProductionEnvironment($paypalAcc->clientId, $paypalAcc->clientSecret);

            $client = new PayPalHttpClient($environment);
            $captureRequest = new OrdersCaptureRequest($token);
            $captureRequest->prefer('return=representation');

            $response = $client->execute($captureRequest);

            if (($response->result->status ?? '') === 'COMPLETED') {
                $deposit->detail = json_decode(json_encode($response->result->payer ?? []));
                $deposit->save();

                PaymentController::userDataUpdate($deposit);

                $notify[] = ['success', 'Payment captured successfully'];

                return to_route(gatewayRedirectUrl(true))->withNotify($notify);
            }

            $notify[] = ['error', 'Payment capture failed'];

            return to_route(gatewayRedirectUrl())->withNotify($notify);
        } catch (HttpException|\Throwable) {
            $notify[] = ['error', 'Unable to verify PayPal payment'];

            return to_route(gatewayRedirectUrl())->withNotify($notify);
        }
    }
}
