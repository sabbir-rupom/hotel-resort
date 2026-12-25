<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Subscriber;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class SiteController extends Controller
{
    public function cookieAccept()
    {
        $general = gs();
        Cookie::queue('gdpr_cookie', $general->site_name, 43200);
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Cookie accepted']);
        } else {
            return back();
        }
    }

    public function cookiePolicy()
    {
        return view('frontend.cookie-policy', ['cookieView' => true]);
    }

    public function changeLanguage(Request $request)
    {
        $language = getLanguage($request->language ?? 'en');
        session()->put('lang', $language?->code ?? 'en');

        return back();
    }

    public function subscribe(Request $request)
    {
        if (auth('admin')->check() || auth('receptionist')->check()) {
            // Block unautorized users from continuing
            return response()->json(['error' => true, 'message' => 'Action unauthorized']);
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255|unique:subscribers,email',
        ]);
        if (! $validator->passes()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }
        $newSubscriber = new Subscriber;
        $newSubscriber->email = $request->email;
        $newSubscriber->save();

        return response()->json(['success' => true, 'message' => 'Thanks for subscribing us.']);
    }

    public function contactSubmit(Request $request)
    {
        if (auth('admin')->check() || auth('receptionist')->check()) {
            // Block unautorized users from continuing
            $notify[] = ['error', 'Action unauthorized'];

            return back()->withNotify($notify);
        }

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required',
        ]);

        if (! verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];

            return back()->withNotify($notify);
        }

        $random = getNumber();

        DB::beginTransaction();
        try {

            $ticket = new SupportTicket;
            $ticket->user_id = auth()->id() ?? 0;
            $ticket->name = $request->name;
            $ticket->email = $request->email;
            $ticket->priority = 2;

            $ticket->ticket = $random;
            $ticket->subject = $request->subject;
            $ticket->last_reply = Carbon::now();
            $ticket->status = 0;
            $ticket->save();

            $adminNotification = new AdminNotification;
            $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
            $adminNotification->title = 'A new support ticket has opened ';
            $adminNotification->click_url = urlPath('admin.ticket.view', $ticket->id);
            $adminNotification->save();

            $message = new SupportMessage;
            $message->support_ticket_id = $ticket->id;
            $message->message = $request->message;
            $message->save();

            DB::commit();
        } catch (Throwable|Exception $e) {
            DB::rollBack();

            $notify[] = ['error', 'Error occurred while submitting your ticket.'];

            return back()->withNotify($notify);
        }

        if (! auth()->check()) {
            $guestTickets = session()->get('guest_tickets', []);
            $guestTickets[] = (string) $ticket->ticket;
            session()->put('guest_tickets', array_unique($guestTickets));
        }

        $notify[] = ['success', 'Ticket created successfully!'];

        return to_route('ticket.view', [$ticket->ticket])->withNotify($notify);
    }

    public function placeholderImage($size = '300x300')
    {
        if (! is_string($size) || ! preg_match('/^(\d{1,4})x(\d{1,4})$/i', $size, $matches)) {
            $imgWidth = 300;
            $imgHeight = 300;
        } else {
            $imgWidth = max(10, min(2000, (int) $matches[1]));
            $imgHeight = max(10, min(2000, (int) $matches[2]));
        }

        $text = $imgWidth.'×'.$imgHeight;
        $fontFile = resource_path('font/RobotoMono-Regular.ttf');
        $fontSize = (int) round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill = imagecolorallocate($image, 175, 175, 175);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX = (int) (($imgWidth - $textWidth) / 2);
        $textY = (int) (($imgHeight + $textHeight) / 2);
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);

        ob_start();
        imagejpeg($image);
        $content = ob_get_clean();

        return response($content, 200, ['Content-Type' => 'image/jpeg']);
    }

    public function maintenance()
    {
        $pageTitle = 'Maintenance Mode';
        $general = gs();
        if ($general && $general->maintenance_mode == 0) {
            return to_route('home');
        }

        return view('frontend.maintenance', compact('pageTitle'));
    }
}
