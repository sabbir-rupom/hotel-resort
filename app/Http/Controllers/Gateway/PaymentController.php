<?php

namespace App\Http\Controllers\Gateway;

use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\GatewayCurrency;
use App\Models\PaymentLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function deposit()
    {
        $bookingId = session()->get('booking_id');
        $booking = Booking::where('user_id', auth()->id())
            ->where('status', 1)
            ->find($bookingId);

        if (! $booking) {
            $notify[] = ['error', 'Please select an active booking to pay for'];

            return to_route('user.booking.all')->withNotify($notify);
        }

        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', 1);
        })->with('method')->orderby('method_code')->get();
        $pageTitle = 'Payment Methods';

        return view('frontend.user.payment.deposit', compact('gatewayCurrency', 'pageTitle'));
    }

    public function depositInsert(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'method_code' => 'required',
            'currency' => 'required',
        ]);

        $user = auth()->user();
        $gate = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', 1);
        })->where('method_code', $request->method_code)->where('currency', $request->currency)->first();

        if (! $gate) {
            $notify[] = ['error', 'Invalid gateway'];

            return back()->withNotify($notify);
        }

        if ($gate->min_amount > $request->amount || $gate->max_amount < $request->amount) {
            $notify[] = ['error', 'Please follow deposit limit'];

            return back()->withNotify($notify);
        }

        $bookingId = session()->get('booking_id');
        $booking = Booking::where('user_id', $user->id)
            ->where('status', 1)
            ->find($bookingId);

        if (! $booking) {
            $notify[] = ['error', 'Booking session expired or invalid'];

            return to_route('user.booking.all')->withNotify($notify);
        }

        $payableRemaining = round((float) $booking->total_amount - (float) $booking->paid_amount, 2);
        if ((float) $request->amount > $payableRemaining) {
            $notify[] = ['error', 'Amount should be less than or equal to payable amount'];

            return back()->withNotify($notify);
        }

        $charge = $gate->fixed_charge + ($request->amount * $gate->percent_charge / 100);
        $payable = $request->amount + $charge;
        $final_amo = $payable * $gate->rate;

        $data = new Deposit;
        $data->user_id = $user->id;
        $data->booking_id = $booking->id;
        $data->method_code = $gate->method_code;
        $data->method_currency = strtoupper($gate->currency);
        $data->amount = $request->amount;
        $data->charge = $charge;
        $data->rate = $gate->rate;
        $data->final_amo = $final_amo;
        $data->trx = getTrx();
        $data->try = 0;
        $data->status = 0;
        $data->save();
        session()->put('Track', $data->trx);

        return to_route('user.deposit.confirm');
    }

    public function depositConfirm()
    {
        $track = session()->get('Track');
        $deposit = Deposit::where('trx', $track)->where('status', 0)->orderBy('id', 'DESC')->with('gateway')->firstOrFail();

        if ($deposit->method_code >= 1000) {
            return to_route('user.deposit.manual.confirm');
        }

        $dirName = $deposit->gateway->alias;
        $new = __NAMESPACE__.'\\'.$dirName.'\\ProcessController';

        $data = $new::process($deposit);
        $data = json_decode($data);

        if (isset($data->error)) {
            $notify[] = ['error', $data->message];

            return to_route(gatewayRedirectUrl())->withNotify($notify);
        }
        if (isset($data->redirect)) {
            return redirect($data->redirect_url);
        }

        $pageTitle = 'Payment Confirm';

        return view('frontend.'.$data->view, compact('data', 'pageTitle', 'deposit'));
    }

    public static function userDataUpdate($deposit, $isManual = null): void
    {
        $updated = DB::transaction(function () use ($deposit) {
            $lockedDeposit = Deposit::where('id', $deposit->id)->lockForUpdate()->first();
            if (! $lockedDeposit || ! in_array((int) $lockedDeposit->status, [0, 2], true)) {
                return null;
            }

            $lockedDeposit->status = 1;
            $lockedDeposit->save();

            $booking = Booking::where('id', $lockedDeposit->booking_id)->lockForUpdate()->first();
            if ($booking) {
                $booking->paid_amount = round((float) $booking->paid_amount + (float) $lockedDeposit->amount, 2);
                $booking->save();

                $paymentLog = new PaymentLog;
                $paymentLog->booking_id = $booking->id;
                $paymentLog->amount = $lockedDeposit->amount;
                $paymentLog->type = 'RECEIVED';
                $paymentLog->save();
            }

            return [$lockedDeposit, $booking];
        });

        if (! $updated) {
            return;
        }

        [$lockedDeposit, $booking] = $updated;
        $user = User::find($lockedDeposit->user_id);
        $gatewayName = $lockedDeposit->gatewayCurrency()?->name ?? $lockedDeposit->gateway?->name ?? 'Payment Gateway';

        $adminNotification = new AdminNotification;
        $adminNotification->user_id = $user?->id;
        $adminNotification->title = 'Payment successful via '.$gatewayName;
        $adminNotification->click_url = urlPath('admin.deposit.successful');
        $adminNotification->save();

        if ($user && $booking) {
            notify($user, $isManual ? 'PAYMENT_MANUAL_APPROVED' : 'DIRECT_PAYMENT_SUCCESSFUL', [
                'booking_number' => $booking->booking_number,
                'amount' => showAmount($lockedDeposit->amount),
                'charge' => showAmount($lockedDeposit->charge),
                'rate' => $lockedDeposit->rate,
                'method_name' => $gatewayName,
                'method_currency' => $lockedDeposit->method_currency,
                'method_amount' => showAmount($lockedDeposit->final_amo),
            ]);
        }
    }

    public function manualDepositConfirm()
    {
        $track = session()->get('Track');
        $data = Deposit::with('gateway')->where('status', 0)->where('trx', $track)->first();
        if (! $data) {
            return to_route(gatewayRedirectUrl());
        }
        if ($data->method_code > 999) {
            $pageTitle = 'Deposit Confirm';
            $method = $data->gatewayCurrency();
            $gateway = $method->method;

            return view('frontend.user.payment.manual', compact('data', 'pageTitle', 'method', 'gateway'));
        }
        abort(404);
    }

    public function manualDepositUpdate(Request $request)
    {
        $track = session()->get('Track');
        $data = Deposit::with('gateway')->where('status', 0)->where('trx', $track)->first();
        if (! $data) {
            return to_route(gatewayRedirectUrl());
        }
        $gatewayCurrency = $data->gatewayCurrency();
        $gateway = $gatewayCurrency->method;
        $formData = $gateway->form?->form_data ?? [];

        $formProcessor = new FormProcessor;
        $validationRule = $formProcessor->valueValidation($formData);
        $request->validate($validationRule);
        $userData = $formProcessor->processFormData($request, $formData);

        $data->detail = $userData;
        $data->status = 2; // pending
        $data->save();

        $adminNotification = new AdminNotification;
        $adminNotification->user_id = $data->user?->id;
        $adminNotification->title = 'Payment request from '.($data->user?->username ?? 'Guest');
        $adminNotification->click_url = urlPath('admin.deposit.details', $data->id);
        $adminNotification->save();

        $user = User::find($data->user_id);
        $booking = Booking::find($data->booking_id);

        if ($user && $booking) {
            notify($user, 'PAYMENT_MANUAL_REQUEST', [
                'booking_number' => $booking->booking_number,
                'amount' => showAmount($data->amount),
                'charge' => showAmount($data->charge),
                'rate' => $data->rate,
                'method_name' => $data->gateway?->name ?? 'Manual',
                'method_currency' => $data->method_currency,
                'method_amount' => showAmount($data->final_amo),
            ]);
        }

        $notify[] = ['success', 'Your payment request has been taken'];

        return to_route('user.booking.all')->withNotify($notify);
    }
}
