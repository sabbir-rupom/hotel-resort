<?php

namespace App\Traits;

use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingActionHistory;
use App\Models\Deposit;
use App\Models\GatewayCurrency;
use App\Models\PaymentLog;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\UsedExtraService;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

trait ManageBooking
{
    protected $userType;

    protected $user;

    protected $column;

    public function room()
    {
        $pageTitle = 'Book Room';
        $roomTypes = RoomType::active()->get(['id', 'name']);

        return view($this->userType.'.booking.book', compact('pageTitle', 'roomTypes'));
    }

    public function todaysBooked()
    {
        $pageTitle = 'Todays Booked Rooms';
        if (request()->type == 'not_booked') {
            $pageTitle = 'Available Rooms to Book Today';
        }

        $rooms = BookedRoom::active()
            ->with([
                'room:id,room_number,room_type_id',
                'room.roomType:id,name',
                'booking:id,user_id,booking_number',
                'booking.user:id,firstname,lastname',
                'extraServices.extraService:id,name',
            ])
            ->where('booked_for', now()->toDateString())
            ->get();

        $bookedRoomIds = $rooms->pluck('room_id')->unique()->toArray();

        $emptyRooms = Room::active()
            ->whereNotIn('id', $bookedRoomIds)
            ->with('roomType:id,name')
            ->select('id', 'room_type_id', 'room_number')
            ->orderBy('room_number')
            ->get();

        return view($this->userType.'.booking.todays_booked', compact('pageTitle', 'rooms', 'emptyRooms'));
    }

    public function searchRoom(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type' => 'required|exists:room_types,id',
            'date' => 'required',
            'rooms' => 'required|integer|gt:0',
        ]);

        if (! $validator->passes()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }

        $date = explode('-', $request->date);

        $request->merge([
            'checkin_date' => trim($date[0] ?? ''),
            'checkout_date' => trim($date[1] ?? ''),
        ]);

        $validator = Validator::make($request->all(), [
            'checkin_date' => 'required|date_format:m/d/Y|after:yesterday',
            'checkout_date' => 'nullable|date_format:m/d/Y|after:checkin_date',
        ]);

        if (! $validator->passes()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }

        $view = $this->getRooms($request);

        if (is_array($view) && isset($view['error'])) {
            return response()->json($view);
        }

        return response()->json(['html' => $view]);
    }

    private function getRooms(Request $request)
    {
        $checkIn = Carbon::parse($request->checkin_date);
        $checkOut = $request->checkout_date ? Carbon::parse($request->checkout_date) : $checkIn;
        $rooms = Room::active()
            ->where('room_type_id', $request->room_type)
            ->with([
                'booked' => function ($q) {
                    $q->active();
                },
                'roomType' => function ($q) {
                    $q->select('id', 'name', 'fare');
                },
            ])
            ->get();

        if (count($rooms) < $request->rooms) {
            return ['error' => ['The requested number of rooms is not available for the selected date']];
        }

        $numberOfRooms = $request->rooms;
        $requestUnitFare = $request->unit_fare;

        return view('partials.rooms', compact('checkIn', 'checkOut', 'rooms', 'numberOfRooms', 'requestUnitFare'))->render();
    }

    public function book(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guest_type' => 'required|in:1,0',
            'guest_name' => 'nullable|required_if:guest_type,0',
            'email' => 'required|email',
            'mobile' => 'nullable|required_if:guest_type,0|regex:/^([0-9]*)$/',
            'room' => 'required|array|min:1',
            'paid_amount' => 'nullable|numeric|gte:0',
        ]);

        if (! $validator->passes()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }

        $guest = [];
        $user = null;

        if ($request->guest_type == 1) {
            $user = User::where('email', $request->email)->first();
            if (! $user) {
                return response()->json(['error' => ['User not found']]);
            }
        } else {
            $guest['name'] = $request->guest_name;
            $guest['email'] = $request->email;
            $guest['mobile'] = $request->mobile;
        }

        DB::beginTransaction();

        try {
            $bookedRoomData = [];
            $calculatedTotal = 0.0;
            $now = now();

            foreach ($request->room as $roomItem) {
                $parts = explode('-', (string) $roomItem, 2);
                if (count($parts) < 2) {
                    DB::rollBack();

                    return response()->json(['error' => ['Invalid room selection format']]);
                }

                $roomId = (int) $parts[0];
                $bookedForDate = Carbon::parse(trim($parts[1]))->format('Y-m-d');

                $isBooked = BookedRoom::active()
                    ->where('room_id', $roomId)
                    ->where('booked_for', $bookedForDate)
                    ->lockForUpdate()
                    ->exists();

                if ($isBooked) {
                    DB::rollBack();

                    return response()->json(['error' => ['One or more selected rooms are already booked for the chosen date.']]);
                }

                $roomModel = Room::active()->with('roomType')->findOrFail($roomId);
                $fare = (float) $roomModel->roomType->fare;
                $calculatedTotal += $fare;

                $bookedRoomData[] = [
                    'booking_id' => 0,
                    'room_id' => $roomModel->id,
                    'booked_for' => $bookedForDate,
                    'fare' => $fare,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $calculatedTotal = round($calculatedTotal, 2);
            $paidAmount = round((float) ($request->paid_amount ?? 0), 2);

            if ($paidAmount > $calculatedTotal) {
                DB::rollBack();

                return response()->json(['error' => ['Paying amount can\'t be greater than total amount']]);
            }

            $booking = new Booking;
            $booking->booking_number = getTrx();
            $booking->user_id = $request->guest_type ? $user->id : 0;
            $booking->guest_details = $guest;
            $booking->total_amount = $calculatedTotal;
            $booking->paid_amount = $paidAmount;
            $booking->status = 1;
            $booking->save();

            if ($paidAmount > 0) {
                $this->paymentLog($booking->id, $paidAmount, 'RECEIVED');
            }

            $this->bookingActionHistory('book_room', $booking->id);

            $bookedRoomData = collect($bookedRoomData)->map(function ($data) use ($booking) {
                $data['booking_id'] = $booking->id;

                return $data;
            })->all();

            BookedRoom::insert($bookedRoomData);
            DB::commit();

            return response()->json(['success' => ['Room booked successfully']]);
        } catch (Throwable $e) {
            DB::rollBack();

            return response()->json(['error' => [$e->getMessage()]]);
        }
    }

    public function activeBookings()
    {
        $pageTitle = 'Upcoming and Running';
        $bookings = $this->bookingData('active');

        return view($this->userType.'.booking.list', compact('pageTitle', 'bookings'));
    }

    public function checkedOutBookingList()
    {
        $pageTitle = 'Checked Out Bookings';
        $bookings = $this->bookingData('checkedOut');

        return view($this->userType.'.booking.list', compact('pageTitle', 'bookings'));
    }

    public function cancelledBookingList()
    {
        $pageTitle = 'Cancelled Bookings';
        $bookings = $this->bookingData('cancelled');

        return view($this->userType.'.booking.list', compact('pageTitle', 'bookings'));
    }

    public function allBookingList()
    {
        $pageTitle = 'All Bookings';
        $bookings = $this->bookingData('ALL');

        return view($this->userType.'.booking.list', compact('pageTitle', 'bookings'));
    }

    public function mergeBooking(Request $request, $id)
    {
        $parentBooking = Booking::active()->findOrFail($id);

        $request->merge(['merge_with' => $parentBooking->booking_number]);

        $request->validate([
            'booking_numbers' => 'required|array',
            'booking_numbers.*' => 'exists:bookings,booking_number|different:merge_with',
        ], [
            'booking_numbers.*.different' => 'All booking numbers must be different from the booking number of merging with',
        ]);

        $check = Booking::whereIn('booking_number', $request->booking_numbers)->where('status', '!=', 1)->first();

        if ($check) {
            $notify[] = ['error', $check->booking_number.' can\'t be merged. Only running bookings are able to merge.'];

            return back()->withNotify($notify);
        }

        DB::transaction(function () use ($request, $parentBooking) {
            foreach ($request->booking_numbers as $orderNumber) {
                $booking = Booking::where('booking_number', $orderNumber)->first();
                if (! $booking) {
                    continue;
                }
                $booking->usedExtraService()->update(['booking_id' => $parentBooking->id]);
                $booking->bookedRoom()->update(['booking_id' => $parentBooking->id]);

                BookingActionHistory::where('booking_id', $booking->id)->delete();
                PaymentLog::where('booking_id', $booking->id)->update(['booking_id' => $parentBooking->id]);

                $parentBooking->total_amount += $booking->total_amount;
                $parentBooking->paid_amount += $booking->paid_amount;
                $parentBooking->save();
                $booking->delete();
            }

            $this->bookingActionHistory(
                'merged_booking',
                $parentBooking->id,
                implode(', ', $request->booking_numbers).' merged with '.$parentBooking->booking_number
            );
        });

        $notify[] = ['success', 'Bookings merged successfully'];

        return redirect()->route($this->userType.'.booking.details', $parentBooking->id)->withNotify($notify);
    }

    public function payment(Request $request, $id)
    {
        $request->validate([
            'type' => 'string|in:return,receive',
            'amount' => 'required|numeric|gt:0',
        ]);

        $booking = Booking::withSum('usedExtraService', 'total_amount')
            ->withSum(['bookedRoom' => function ($booked) {
                $booked->whereIn('status', [1, 9]);
            }], 'fare')->findOrFail($id);

        $booking = $this->adjustTotalAmount($booking);

        if (intval($booking->status) !== 1) {
            $notify[] = ['error', 'Amount should be paid while booking is active'];

            return back()->withNotify($notify);
        }

        if ($request->type === 'receive') {
            return $this->receivePayment($booking, round((float) $request->amount, 2));
        }

        return $this->returnPayment($booking, round((float) $request->amount, 2));
    }

    protected function receivePayment($booking, float $receivingAmount)
    {
        $due = round((float) $booking->total_amount - (float) $booking->paid_amount, 2);

        if ($receivingAmount > $due) {
            $notify[] = ['error', 'Amount shouldn\'t be greater than payable amount'];

            return back()->withNotify($notify);
        }

        DB::beginTransaction();
        try {
            $this->deposit($booking, $receivingAmount);
            $this->paymentLog($booking->id, $receivingAmount, 'RECEIVED');
            $this->bookingActionHistory('payment_received', $booking->id);

            $booking->paid_amount = round((float) $booking->paid_amount + $receivingAmount, 2);
            $booking->save();

            DB::commit();

            $notify[] = ['success', 'Payment received successfully'];
        } catch (Throwable $e) {
            DB::rollBack();

            $notify[] = ['error', 'Error occurred! '.$e->getMessage()];
        }

        return back()->withNotify($notify);
    }

    protected function returnPayment($booking, float $returningAmount)
    {
        $due = round((float) $booking->total_amount - (float) $booking->paid_amount, 2);

        if ($due >= 0) {
            $notify[] = ['error', 'Invalid action'];

            return back()->withNotify($notify);
        }

        $refundable = abs($due);

        if ($returningAmount > $refundable) {
            $notify[] = ['error', 'Amount shouldn\'t be greater than refundable amount'];

            return back()->withNotify($notify);
        }

        DB::transaction(function () use ($booking, $returningAmount) {
            $this->paymentLog($booking->id, $returningAmount, 'RETURNED');
            $this->bookingActionHistory('payment_returned', $booking->id);

            $booking->paid_amount = round((float) $booking->paid_amount - $returningAmount, 2);
            $booking->save();
        });

        $notify[] = ['success', 'Payment returned successfully'];

        return back()->withNotify($notify);
    }

    protected function deposit($booking, float $payableAmount): bool
    {
        $gate = GatewayCurrency::where('method_code', 0)->first()
            ?? GatewayCurrency::where('gateway_alias', 'cash_payment')->first();

        $data = new Deposit;
        $data->user_id = $booking->user_id;
        $data->booking_id = $booking->id;
        $data->method_code = $gate ? $gate->method_code : 0;
        $data->method_currency = strtoupper((string) ($gate?->currency ?? gs()->cur_text ?? 'USD'));
        $data->amount = $payableAmount;
        $data->charge = 0;
        $data->rate = $gate ? $gate->rate : 1;
        $data->final_amo = $payableAmount;
        $data->trx = getTrx();
        $data->try = 0;
        $data->status = 1;
        $data->save();

        return true;
    }

    public function checkOutPreview($id)
    {
        $booking = Booking::withSum('usedExtraService', 'total_amount')
            ->withSum(['bookedRoom' => function ($booked) {
                $booked->whereIn('status', [1, 9]);
            }], 'fare')->findOrFail($id);

        if (intval($booking->status) === 1) {
            $booking = $this->adjustTotalAmount($booking);
            $pageTitle = 'Check Out - '.$booking->booking_number;

            return view($this->userType.'.booking.check_out', compact('pageTitle', 'booking'));
        } elseif (intval($booking->status) === 9) {
            return redirect()->route($this->userType.'.booking.details', $id)->withNotify([
                ['warning', 'Booking is already checked out'],
            ]);
        }

        $notify[] = ['error', 'This is not an active booking.'];

        return back()->withNotify($notify);
    }

    public function checkOut($id)
    {
        $booking = Booking::active()
            ->withMin('bookedRoom', 'booked_for')
            ->withSum(['bookedRoom' => function ($booked) {
                $booked->whereIn('status', [1, 9]);
            }], 'fare')
            ->withSum('usedExtraService', 'total_amount')
            ->findOrFail($id);

        $checkedInDate = $booking->booked_room_min_booked_for;

        if ($checkedInDate && $checkedInDate > now()->toDateString()) {
            $notify[] = ['error', 'Check-in date for this booking is greater than now'];

            return back()->withNotify($notify);
        }

        $booking = $this->adjustTotalAmount($booking);

        $totalAmount = round(floatval($booking->total_amount), 2);
        $paidAmount = round(floatval($booking->paid_amount), 2);
        $dueAmount = round($totalAmount - $paidAmount, 2);

        if ($dueAmount > 0) {
            $notify[] = ['error', 'The due amount must be paid before check-out.'];

            return back()->withNotify($notify);
        }

        if ($dueAmount < 0) {
            $notify[] = ['error', 'Pay the extra amount to the guest, before checkout.'];

            return back()->withNotify($notify);
        }

        DB::transaction(function () use ($booking) {
            $this->bookingActionHistory('checked_out', $booking->id);

            $booking->bookedRoom()->where('status', '!=', 3)->update(['status' => 9]);
            $booking->status = 9;
            $booking->checked_out_at = now();
            $booking->save();
        });

        $notify[] = ['success', 'Booking checked out successfully'];

        return redirect()->route($this->userType.'.booking.details', $id)->withNotify($notify);
    }

    public function generateInvoice($bookingId)
    {
        $booking = Booking::with([
            'bookedRoom' => function ($query) {
                $query->select('id', 'booking_id', 'room_id', 'fare', 'status', 'booked_for')
                    ->whereIn('status', [1, 9]);
            },
            'bookedRoom.room:id,room_type_id,room_number',
            'bookedRoom.room.roomType:id,name',
            'usedExtraService.room',
            'usedExtraService.extraService',
            'user:id,firstname,lastname,username,email,mobile',
            'payments',
        ])
            ->withSum(['bookedRoom' => function ($booked) {
                $booked->whereIn('status', [1, 9]);
            }], 'fare')
            ->withSum('usedExtraService', 'total_amount')
            ->findOrFail($bookingId);

        $booking = $this->adjustTotalAmount($booking);

        $pdf = Pdf::loadView('partials.invoice', ['booking' => $booking]);

        return $pdf->stream($booking->booking_number.'.pdf');
    }

    protected function adjustTotalAmount($booking)
    {
        $totalAmount = round(floatval($booking->total_amount), 2);
        $totalRoomFare = round(floatval($booking->booked_room_sum_fare ?? 0), 2);
        $totalServiceCharge = round(floatval($booking->used_extra_service_sum_total_amount ?? 0), 2);
        $expectedTotal = round($totalRoomFare + $totalServiceCharge, 2);

        if ($totalRoomFare > 0 && abs($expectedTotal - $totalAmount) > 0.001) {
            $booking->total_amount = $expectedTotal;
            $booking->save();
        }

        return $booking;
    }

    public function bookingDetails($id)
    {
        $booking = Booking::findOrFail($id);
        $pageTitle = 'Booking Details of '.$booking->booking_number;
        $bookedRooms = BookedRoom::where('booking_id', $id)->with('booking.user', 'room.roomType')->orderBy('booked_for')->get()->groupBy('booked_for');

        return view($this->userType.'.booking.details', compact('pageTitle', 'bookedRooms', 'booking'));
    }

    public function extraServiceDetail($id)
    {
        $booking = Booking::where('id', $id)->firstOrFail();
        $services = UsedExtraService::where('booking_id', $id)->with('extraService', 'room')->paginate(getPaginate());
        $pageTitle = 'Service Details - '.$booking->booking_number;

        return view($this->userType.'.booking.service_details', compact('pageTitle', 'services'));
    }

    protected function bookingData($scope)
    {
        $request = request();
        $query = Booking::query();

        if ($scope != 'ALL') {
            $query = $query->$scope();
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($outer) use ($search) {
                $outer->whereHas('user', function ($q) use ($search) {
                    $q->where('username', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%")
                        ->orWhere('mobile', 'like', "%$search%");
                })->orWhere(function ($q) use ($search) {
                    $q->where('guest_details->name', 'like', "%$search%")
                        ->orWhere('guest_details->email', 'like', "%$search%")
                        ->orWhere('guest_details->mobile', 'like', "%$search%")
                        ->orWhere('booking_number', 'like', '%'.$search.'%');
                });
            });
        }

        if ($request->date) {
            $date = explode('-', $request->date);

            $request->merge([
                'checkin_date' => trim($date[0] ?? ''),
                'checkout_date' => trim($date[1] ?? '') ?: trim($date[0] ?? ''),
            ]);

            $request->validate([
                'checkin_date' => 'required|date_format:m/d/Y',
                'checkout_date' => 'nullable|date_format:m/d/Y|after_or_equal:checkin_date',
            ]);

            $checkIn = Carbon::parse($request->checkin_date)->format('Y-m-d');
            $checkOut = Carbon::parse($request->checkout_date)->format('Y-m-d');

            $query->whereHas('bookedRoom', function ($q) use ($checkIn, $checkOut) {
                $q->where('booked_for', '>=', $checkIn)->where('booked_for', '<=', $checkOut);
            });
        }

        return $query->with('bookedRoom.room', 'user')
            ->withMin('bookedRoom', 'booked_for')
            ->withMax('bookedRoom', 'booked_for')
            ->withSum('usedExtraService', 'total_amount')
            ->withSum(['bookedRoom' => fn ($q) => $q->whereIn('status', [1, 9])], 'fare')
            ->orderBy('booked_room_min_booked_for', 'asc')
            ->latest()
            ->paginate(getPaginate());
    }

    protected function bookingActionHistory($remark, $bookingId, $details = null): void
    {
        $bookingActionHistory = new BookingActionHistory;
        $bookingActionHistory->booking_id = $bookingId;
        $bookingActionHistory->remark = $remark;
        $bookingActionHistory->details = $details;

        $column = $this->column;
        if ($column && $this->user) {
            $bookingActionHistory->$column = $this->user->id;
        }
        $bookingActionHistory->save();
    }

    protected function paymentLog($bookingId, $amount, $type): void
    {
        $column = $this->column;

        $paymentLog = new PaymentLog;
        $paymentLog->booking_id = $bookingId;
        $paymentLog->amount = $amount;
        $paymentLog->type = $type;
        if ($column && $this->user) {
            $paymentLog->$column = $this->user->id;
        }
        $paymentLog->save();
    }

    public function cancelBooking($id)
    {
        $booking = Booking::active()->withMin('bookedRoom', 'booked_for')->findOrFail($id);

        $checkIn = $booking->booked_room_min_booked_for;

        if ($checkIn && $checkIn <= now()->toDateString()) {
            $notify[] = ['error', 'Only future days bookings can be cancelled'];

            return back()->withNotify($notify);
        }

        $rooms = Room::whereIn('id', $booking->bookedRoom()->pluck('room_id')->toArray())->pluck('room_number')->toArray();

        DB::transaction(function () use ($booking) {
            $this->bookingActionHistory('cancel_booking', $booking->id);
            $booking->bookedRoom()->update(['status' => 3]);
            $booking->status = 3;

            if ($booking->paid_amount > 0) {
                $this->paymentLog($booking->id, $booking->paid_amount, 'RETURNED');
                $booking->paid_amount = 0;
            }

            $booking->save();
        });

        if ($booking->user) {
            $firstDate = $booking->bookedRoom->first()?->booked_for;
            $lastDate = $booking->bookedRoom->last()?->booked_for;
            notify($booking->user, 'BOOKING_CANCELLED', [
                'booking_number' => $booking->booking_number,
                'rooms' => implode(', ', $rooms),
                'check_in' => $firstDate ? Carbon::parse($firstDate)->format('d M, Y') : '',
                'check_out' => $lastDate ? Carbon::parse($lastDate)->format('d M, Y') : '',
            ]);
        }

        $notify[] = ['success', 'Booking cancelled successfully'];

        return back()->withNotify($notify);
    }

    public function cancelBookingByDate($id, $date)
    {
        $booking = Booking::findOrFail($id);

        if ($date <= now()->format('Y-m-d')) {
            $notify[] = ['error', 'Only upcoming bookings can be cancelled'];

            return back()->withNotify($notify);
        }

        if ($booking->status == 9 || $booking->status == 3) {
            $notify[] = ['error', 'This booking can\'t be cancelled'];

            return back()->withNotify($notify);
        }

        $bookedRooms = $booking->bookedRoom()->where('booked_for', $date)->where('status', 1)->pluck('room_id')->toArray();

        DB::transaction(function () use ($booking, $date) {
            $roomsFare = $booking->bookedRoom()->where('booked_for', $date)->where('status', 1)->sum('fare');
            $booking->total_amount = max(0, round((float) $booking->total_amount - (float) $roomsFare, 2));
            $booking->save();

            $booking->bookedRoom()->where('booked_for', $date)->where('status', 1)->update(['status' => 3]);
            $this->bookingActionHistory('cancel_booking', $booking->id, 'Canceled Booking of '.showDateTime($date, 'd M, Y'));
        });

        $rooms = Room::whereIn('id', $bookedRooms)->pluck('room_number')->toArray();

        if ($booking->user) {
            notify($booking->user, 'BOOKING_CANCELLED_BY_DATE', [
                'booking_number' => $booking->booking_number,
                'date' => showDateTime($date, 'd M, Y'),
                'rooms' => implode(', ', $rooms),
            ]);
        }

        $notify[] = ['success', 'Booking cancelled successfully'];

        return back()->withNotify($notify);
    }

    public function cancelBookedRoom($id)
    {
        $bookedRoom = BookedRoom::findOrFail($id);

        if ($bookedRoom->booked_for <= now()->toDateString()) {
            $notify[] = ['error', 'Only future date\'s bookings can be cancelled'];

            return back()->withNotify($notify);
        }

        if ($bookedRoom->status == 9 || $bookedRoom->status == 3) {
            $notify[] = ['error', 'This room can\'t be cancelled'];

            return back()->withNotify($notify);
        }

        $booking = Booking::findOrFail($bookedRoom->booking_id);

        DB::transaction(function () use ($booking, $bookedRoom) {
            $this->bookingActionHistory('cancel_room', $booking->id);

            $booking->total_amount = max(0, round((float) $booking->total_amount - (float) $bookedRoom->fare, 2));
            $booking->save();

            $bookedRoom->status = 3;
            $bookedRoom->save();
        });

        $notify[] = ['success', 'Room cancelled successfully'];

        return back()->withNotify($notify);
    }
}
