<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function processBookingRequest(Request $request)
    {
        try {
            if ($request->filled('dates')) {
                $dateRange = preg_split('/\s*-\s*/', trim((string) $request->dates));

                $checkIn = ! empty($dateRange[0]) ? Carbon::parse(trim($dateRange[0]))->format('Y-m-d') : null;
                $checkOut = ! empty($dateRange[1]) ? Carbon::parse(trim($dateRange[1]))->format('Y-m-d') : null;
                $request->mergeIfMissing(['check_in' => $checkIn, 'check_out' => $checkOut]);
            }
        } catch (\Throwable) {
            $notify[] = ['error', 'Invalid check-in or check-out date format'];

            return redirect()->back()->withNotify($notify);
        }

        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'check_in' => 'required|date|after:yesterday',
            'check_out' => 'required|date|after:check_in',
            'rooms' => 'required|integer|gt:0',
        ], [
            'room_type_id.required' => 'Room not selected',
            'check_in.required' => 'Check-in date not found',
            'check_out.required' => 'Check-out date not found',
            'check_out.after' => 'Check-out date must be after check-in date',
            'rooms.required' => 'Number of rooms must be greater than 0',
        ]);

        $roomType = RoomType::active()->findOrFail($request->room_type_id);

        if (! auth()->check()) {
            session()->put('BOOKING_REQUEST', route('room.detail', $roomType->id));

            return to_route('user.login');
        }

        $checkInDate = Carbon::parse($request->check_in)->startOfDay();
        $checkOutDate = Carbon::parse($request->check_out)->startOfDay();

        $availableRoom = getMinimumAvailableRoom($checkInDate, $checkOutDate, $roomType->id);

        if ((int) $request->rooms > $availableRoom) {
            $notify[] = ['error', 'Number of rooms exceeds the available limit'];

            return back()->withNotify($notify);
        }

        $nights = max(1, (int) $checkInDate->diffInDays($checkOutDate));

        $bookingRequest = new BookingRequest;
        $bookingRequest->user_id = auth()->id();
        $bookingRequest->number_of_rooms = (int) $request->rooms;
        $bookingRequest->number_of_adults = max(1, (int) ($request->guests ?? 1));
        $bookingRequest->number_of_childs = max(0, (int) ($request->childs ?? 0));
        $bookingRequest->room_type_id = $roomType->id;
        $bookingRequest->check_in = $checkInDate->toDateString();
        $bookingRequest->check_out = $checkOutDate->toDateString();
        $bookingRequest->unit_fare = $roomType->fare;
        $bookingRequest->total_amount = round((float) $roomType->fare * (int) $request->rooms * $nights, 2);
        $bookingRequest->save();

        $notify[] = ['success', 'Booking request is sent successfully'];

        return redirect()->route('user.booking.request.all')->withNotify($notify);
    }

    public function allBookings()
    {
        $pageTitle = 'Booking History';
        $bookings = Booking::where('user_id', auth()->id())->withMin('bookedRoom', 'booked_for')
            ->withMax('bookedRoom', 'booked_for')
            ->withSum('usedExtraService', 'total_amount')
            ->orderBy('booked_room_min_booked_for', 'asc')
            ->latest()
            ->paginate(getPaginate());

        return view('frontend.user.booking.all', compact('pageTitle', 'bookings'));
    }

    public function bookingRequestList()
    {
        $bookingRequests = BookingRequest::where('user_id', auth()->id())->with('roomType')->latest()->paginate(getPaginate());

        return view('frontend.user.booking.request', compact('bookingRequests'));
    }

    public function deleteBookingRequest($id)
    {
        BookingRequest::initial()->where('user_id', auth()->id())->where('id', $id)->delete();

        $notify[] = ['success', 'Booking request deleted successfully'];

        return back()->withNotify($notify);
    }

    public function bookingDetails($id)
    {
        $user = auth()->user();
        $booking = Booking::where('user_id', $user->id)->with([
            'bookedRoom' => function ($query) {
                $query->select('id', 'booking_id', 'room_id', 'fare', 'status', 'booked_for')
                    ->whereIn('status', [1, 9]);
            },
            'bookedRoom.room:id,room_type_id,room_number',
            'bookedRoom.room.roomType:id,name',
            'usedExtraService.room',
            'usedExtraService.extraService',
            'payments',
        ])->findOrFail($id);

        $pageTitle = 'Booking Details Of : '.$booking->booking_number;

        return view('frontend.user.booking.details', compact('pageTitle', 'booking'));
    }

    public function payment($id)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->where('status', 1)
            ->findOrFail($id);

        $payable = getAmount($booking->total_amount - $booking->paid_amount);
        if ($payable <= 0) {
            $notify[] = ['info', 'No payable balance remaining for this booking'];

            return back()->withNotify($notify);
        }

        session()->put('amount', $payable);
        session()->put('booking_id', $booking->id);

        return redirect()->route('user.deposit');
    }
}
