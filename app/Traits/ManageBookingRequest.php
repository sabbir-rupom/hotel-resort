<?php

namespace App\Traits;

use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait ManageBookingRequest
{
    use ManageBooking;

    public function index()
    {
        $pageTitle = 'All Booking Request';
        $bookingRequests = $this->bookingRequestData('initial');

        return view($this->userType.'.booking.request_list', compact('pageTitle', 'bookingRequests'));
    }

    public function cancelledBookings()
    {
        $pageTitle = 'Cancelled Booking Request';
        $bookingRequests = $this->bookingRequestData('cancelled');

        return view($this->userType.'.booking.cancelled_requests', compact('pageTitle', 'bookingRequests'));
    }

    public function cancel($id)
    {
        $bookingRequest = BookingRequest::initial()->findOrFail($id);

        $bookingRequest->status = 3;
        $bookingRequest->save();

        if ($bookingRequest->user) {
            notify($bookingRequest->user, 'BOOKING_REQUEST_CANCELLED', [
                'room_type' => $bookingRequest->roomType?->name ?? '',
                'number_of_rooms' => $bookingRequest->number_of_rooms,
                'check_in' => showDateTime($bookingRequest->check_in, 'd M, Y'),
                'check_out' => showDateTime($bookingRequest->check_out, 'd M, Y'),
            ]);
        }

        $notify[] = ['success', 'Booking request cancelled successfully'];

        return back()->withNotify($notify);
    }

    public function approve(Request $request, $id)
    {
        $bookingRequest = BookingRequest::with('user', 'roomType:id,name')->findOrFail($id);
        if ($bookingRequest->status) {
            $notify[] = ['error', 'This booking request already processed'];

            return to_route($this->userType.'.booking.request.all')->withNotify($notify);
        }
        $pageTitle = 'Assign Room';

        $request->merge([
            'room_type' => $bookingRequest->room_type_id,
            'rooms' => $bookingRequest->number_of_rooms,
            'checkin_date' => $bookingRequest->check_in,
            'checkout_date' => $bookingRequest->check_out,
            'unit_fare' => $bookingRequest->unit_fare,
        ]);

        $view = $this->getRooms($request);
        if (is_array($view) && isset($view['error'])) {
            $notify[] = ['error', $view['error'][0] ?? 'Rooms not available'];

            return back()->withNotify($notify);
        }

        $checkOut = $bookingRequest->check_out ? Carbon::parse($bookingRequest->check_out) : null;

        return view($this->userType.'.booking.request_approve', compact('pageTitle', 'view', 'bookingRequest', 'checkOut'));
    }

    public function assignRoom(Request $request)
    {
        $request->validate([
            'booking_request_id' => 'required|exists:booking_requests,id',
            'room' => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {
            $bookingRequest = BookingRequest::with('user', 'roomType')
                ->where('id', $request->booking_request_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $bookingRequest->status !== 0) {
                DB::rollBack();
                $notify[] = ['error', 'This booking request has already been processed'];

                return redirect()->route($this->userType.'.booking.request.all')->withNotify($notify);
            }

            $user = $bookingRequest->user;
            $status = 1;
            $roomIds = [];
            $bookedRoomEntries = [];
            $totalFare = 0.0;

            foreach ($request->room as $roomItem) {
                $parts = explode('-', (string) $roomItem, 2);
                if (count($parts) < 2) {
                    DB::rollBack();
                    $notify[] = ['error', 'Invalid room selection format'];

                    return back()->withNotify($notify);
                }

                $roomId = (int) $parts[0];
                $bookedForDate = Carbon::parse(trim($parts[1]))->format('Y-m-d');

                $alreadyBooked = BookedRoom::active()
                    ->where('room_id', $roomId)
                    ->where('booked_for', $bookedForDate)
                    ->lockForUpdate()
                    ->exists();

                if ($alreadyBooked) {
                    DB::rollBack();
                    $notify[] = ['error', 'One or more selected rooms are already booked for the chosen date'];

                    return back()->withNotify($notify);
                }

                $roomModel = Room::active()->with('roomType')->findOrFail($roomId);
                $fare = (float) $roomModel->roomType->fare;
                $totalFare += $fare;

                $bookedRoomEntries[] = [
                    'room_id' => $roomModel->id,
                    'booked_for' => $bookedForDate,
                    'fare' => $fare,
                ];
                $roomIds[] = $roomModel->id;
            }

            $booking = new Booking;
            $booking->booking_number = getTrx();
            $booking->user_id = $user->id;
            $booking->total_amount = round($totalFare > 0 ? $totalFare : (float) $bookingRequest->total_amount, 2);
            $booking->status = $status;
            $booking->save();

            $this->bookingActionHistory('approve_booking_request', $booking->id);

            foreach ($bookedRoomEntries as $entry) {
                $bookedRoom = new BookedRoom;
                $bookedRoom->booking_id = $booking->id;
                $bookedRoom->room_id = $entry['room_id'];
                $bookedRoom->booked_for = $entry['booked_for'];
                $bookedRoom->fare = $entry['fare'];
                $bookedRoom->status = $status;
                $bookedRoom->save();
            }

            $bookingRequest->booking_id = $booking->id;
            $bookingRequest->status = $status;
            $bookingRequest->save();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $notify[] = ['error', 'Unable to approve booking request: '.$e->getMessage()];

            return back()->withNotify($notify);
        }

        $roomNumbers = Room::whereIn('id', array_unique($roomIds))->pluck('room_number')->toArray();
        $rooms = implode(', ', $roomNumbers);

        if ($user) {
            notify($user, 'ROOM_BOOKED', [
                'booking_number' => $booking->booking_number,
                'amount' => showAmount($booking->total_amount),
                'rooms' => $rooms,
                'check_in' => Carbon::parse($bookingRequest->check_in)->format('d M, Y'),
                'check_out' => Carbon::parse($bookingRequest->check_out)->format('d M, Y'),
            ]);
        }

        $notify[] = ['success', 'Booking Request approved successfully'];

        return redirect()->route($this->userType.'.booking.request.all')->withNotify($notify);
    }

    protected function bookingRequestData($scope)
    {
        $query = BookingRequest::$scope();

        if (request()->search) {
            $search = request()->search;
            $query = $query->whereHas('user', function ($user) use ($search) {
                $user->where('username', 'like', '%'.$search.'%')->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        return $query->with('user', 'roomType')->latest()->paginate(getPaginate());
    }
}
