<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Deposit;
use App\Models\PaymentLog;
use App\Models\Room;
use App\Models\User;
use App\Models\UserLogin;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $pageTitle = 'Dashboard';
        // User Info
        $widget['total_users'] = User::count();
        $widget['verified_users'] = User::where('status', 1)->where('ev', 1)->where('sv', 1)->count();
        $widget['email_unverified_users'] = User::emailUnverified()->count();
        $widget['mobile_unverified_users'] = User::mobileUnverified()->count();

        $hotel['today_booked'] = BookedRoom::active()->where('booked_for', Carbon::now()->format('Y-m-d'))->count();
        $hotel['today_available'] = Room::active()
            ->whereNotIn('id', BookedRoom::active()
                ->where('booked_for', Carbon::now()->format('Y-m-d'))
                ->pluck('room_id')
                ->toArray())
            ->count();
        $hotel['booking_requests'] = BookingRequest::initial()->count();
        $hotel['running_bookings'] = Booking::active()->count();

        // user Browsing, Country, Operating Log
        $userLoginData = UserLogin::where('created_at', '>=', Carbon::now()->subDay(30))->get(['browser', 'os', 'country']);

        $chart['user_browser_counter'] = $userLoginData->groupBy('browser')->map(function ($item, $key) {
            return collect($item)->count();
        });

        $chart['user_os_counter'] = $userLoginData->groupBy('os')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_country_counter'] = $userLoginData->groupBy('country')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(5);

        $deposit['total_deposit_amount'] = Deposit::successful()->sum('amount');
        $deposit['total_deposit_pending'] = Deposit::pending()->count();
        $deposit['total_deposit_rejected'] = Deposit::rejected()->count();
        $deposit['total_deposit_charge'] = Deposit::successful()->sum('charge');

        // Monthly Booking
        $report['months'] = collect([]);
        $report['booking_month_amount'] = collect([]);
        $report['booking_cancel_amount'] = collect([]);

        $driver = DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite' ? "strftime('%Y-%m', booked_for)" : "DATE_FORMAT(booked_for,'%M-%Y')";
        $dateExpr = $driver === 'sqlite' ? "strftime('%Y-%m-%d', created_at)" : "DATE_FORMAT(created_at,'%Y-%m-%d')";

        $bookingMonth = BookedRoom::where('booked_for', '>=', Carbon::now()->subYear())
            ->whereIn('status', [1, 9])
            ->selectRaw('SUM(CASE WHEN status IN (1, 9) THEN fare ELSE 0 END) as bookingAmount')
            ->selectRaw("{$monthExpr} as months")
            ->groupBy('months')
            ->orderByRaw('MIN(booked_for) asc')
            ->get()
            ->map(function ($row) {
                $row->months = Carbon::parse($row->months)->format('F-Y');

                return $row;
            });

        $bookingMonth->each(function ($bookingData) use ($report) {
            $report['months']->push($bookingData->months);
            $report['booking_month_amount']->push(getAmount($bookingData->bookingAmount));
        });

        $trxReport['date'] = collect([]);
        $plusTrx = PaymentLog::where('type', 'RECEIVED')->where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw("SUM(amount) as amount, {$dateExpr} as date")
            ->groupBy('date')
            ->orderByRaw('MIN(created_at) asc')
            ->get();

        $plusTrx->each(function ($trxData) use ($trxReport) {
            $trxReport['date']->push($trxData->date);
        });

        $minusTrx = PaymentLog::where('type', 'RETURNED')->where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw("SUM(amount) as amount, {$dateExpr} as date")
            ->groupBy('date')
            ->orderByRaw('MIN(created_at) asc')
            ->get();

        $minusTrx->each(function ($trxData) use ($trxReport) {
            $trxReport['date']->push($trxData->date);
        });

        $trxReport['date'] = dateSorting($trxReport['date']->unique()->values()->toArray());
        $months = $report['months'];

        return view('admin.dashboard', compact('pageTitle', 'widget', 'chart', 'deposit', 'report', 'bookingMonth', 'months', 'hotel', 'trxReport', 'plusTrx', 'minusTrx'));
    }
}
