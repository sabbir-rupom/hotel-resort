<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Deposit;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function home()
    {

        $user = auth()->user();
        $pageTitle = 'Dashboard';
        $pageTitle = 'Dashboard';
        $bookings = Booking::where('user_id', $user->id)->with(
            'bookedRoom:id,booking_id,room_id,booked_for',
            'bookedRoom.room:id,room_type_id,room_number',
            'bookedRoom.room.roomType:id,name'
        )->latest()->limit(10)->paginate(10);

        $booking['total'] = Booking::where('user_id', $user->id)->count();
        $booking['successful'] = Booking::active()->where('user_id', $user->id)->count();
        $booking['cancelled'] = Booking::cancelled()->where('user_id', $user->id)->count();
        $booking['checkedOut'] = Booking::checkedOut()->where('user_id', $user->id)->count();
        $booking['request'] = BookingRequest::initial()->where('user_id', $user->id)->count();
        $booking['total_payment'] = Deposit::successful()->where('user_id', $user->id)->sum('amount');

        return view('frontend.user.dashboard', compact('pageTitle', 'user', 'booking', 'bookings'));
    }

    public function attachmentDownload(string $fileHash)
    {
        try {
            $filePath = decrypt($fileHash);
        } catch (DecryptException) {
            abort(404);
        }

        $realUploads = realpath(public_path('uploads'));
        $resolved = realpath(str_starts_with((string) $filePath, DIRECTORY_SEPARATOR) || preg_match('/^[a-zA-Z]:[\\\\\/]/', (string) $filePath)
            ? (string) $filePath
            : public_path((string) $filePath));

        if (! $resolved || ! $realUploads || ! str_starts_with($resolved, $realUploads) || ! is_file($resolved)) {
            abort(404);
        }

        $extension = pathinfo($resolved, PATHINFO_EXTENSION);
        $title = slug(gs()->site_name ?? 'hotel').'-attachment.'.$extension;

        return response()->download($resolved, $title);
    }

    public function userData()
    {
        $user = auth()->user();
        if ($user->reg_step == 1) {
            return to_route('user.home');
        }

        return view('frontend.user.user-data', compact('user'));
    }

    public function depositHistory(Request $request)
    {
        $pageTitle = 'Deposit History';
        $deposits = User::find(auth()->user()->id)->deposits();
        if ($request->search) {
            $deposits = $deposits->where('trx', $request->search);
        }
        $deposits = $deposits->with(['gateway'])->orderBy('id', 'desc')->paginate(getPaginate());

        return view('frontend.user.deposit-history', compact('pageTitle', 'deposits'));
    }

    public function userDataSubmit(Request $request)
    {
        $user = User::find(auth()->user()->id);
        if ($user->reg_step == 1) {
            return to_route('user.home');
        }
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
        ]);
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->address = [
            'country' => @$user->address->country,
            'address' => $request->address,
            'state' => $request->state,
            'zip' => $request->zip,
            'city' => $request->city,
        ];
        $user->reg_step = 1;
        $user->save();

        $notify[] = ['success', 'Registration process completed successfully'];

        return to_route('user.home')->withNotify($notify);
    }
}
