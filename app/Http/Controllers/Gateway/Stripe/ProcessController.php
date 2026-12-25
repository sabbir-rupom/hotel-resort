<?php

namespace App\Http\Controllers\Gateway\Stripe;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\StripeV3\ProcessController as StripeCheckoutController;
use Illuminate\Http\Request;

/**
 * Upgraded from legacy server-side raw PAN card tokenization to PCI-compliant Stripe Checkout Sessions (stripe-php v24).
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
