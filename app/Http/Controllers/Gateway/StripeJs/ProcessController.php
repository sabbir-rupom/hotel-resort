<?php

namespace App\Http\Controllers\Gateway\StripeJs;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\StripeV3\ProcessController as StripeCheckoutController;
use Illuminate\Http\Request;

/**
 * Upgraded from retired Stripe Checkout v2 (checkout.js) to PCI-compliant Stripe Checkout Sessions (stripe-php v24).
 */
class ProcessController extends Controller
{
    public static function process($deposit)
    {
        return StripeCheckoutController::process($deposit);
    }

    public function ipn(Request $request)
    {
        return app(StripeCheckoutController::class)->ipn($request);
    }
}
