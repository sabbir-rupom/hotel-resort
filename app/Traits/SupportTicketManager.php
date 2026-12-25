<?php

namespace App\Traits;

use App\Models\AdminNotification;
use App\Models\SupportAttachment;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Carbon\Carbon;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;

trait SupportTicketManager
{
    protected $files;

    protected $allowedExtension = ['jpg', 'png', 'jpeg', 'pdf', 'doc', 'docx'];

    protected $userType;

    protected $user = null;

    protected $column;

    protected $redirectLink;

    protected int $maxSize = 2;

    public function supportTicket()
    {
        $user = $this->user;
        if (! $user) {
            abort(404);
        }
        $pageTitle = 'Support Tickets';
        $supports = SupportTicket::where($this->column, $user->id)->orderBy('id', 'desc')->paginate(getPaginate());

        return view(($this->userType === 'user' ? 'frontend.user' : $this->userType).'.support.index', compact('supports', 'pageTitle'));
    }

    public function openSupportTicket()
    {
        $user = $this->user;
        if (! $user) {
            return to_route('home');
        }
        $pageTitle = 'Open Ticket';

        return view(($this->userType === 'user' ? 'frontend.user' : $this->userType).'.support.create', compact('pageTitle', 'user'));
    }

    public function storeSupportTicket(Request $request)
    {
        $ticket = new SupportTicket;
        $message = new SupportMessage;

        $this->validation($request);

        $column = $this->column;
        $user = $this->user;
        $ticket->$column = $user?->id ?? 0;
        $ticket->ticket = generateTicketId(SupportTicket::query(), 'ticket');
        $ticket->name = $request->name;
        $ticket->email = $request->email;
        $ticket->subject = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status = 0;
        $ticket->priority = $request->priority;
        $ticket->save();

        $message->support_ticket_id = $ticket->id;
        $message->message = $request->message;
        $message->save();

        $adminNotification = new AdminNotification;
        $adminNotification->$column = $user?->id ?? null;
        $adminNotification->title = 'New support ticket has opened';
        $adminNotification->click_url = urlPath('admin.ticket.view', $ticket->id);
        $adminNotification->save();

        if ($request->hasFile('attachments')) {
            $uploadAttachments = $this->storeSupportAttachments($message->id);
            if ($uploadAttachments != 200) {
                return back()->withNotify($uploadAttachments);
            }
        }

        if (! $user) {
            $guestTickets = session()->get('guest_tickets', []);
            $guestTickets[] = (string) $ticket->ticket;
            session()->put('guest_tickets', array_unique($guestTickets));
        }

        $notify[] = ['success', 'Ticket opened successfully!'];

        return to_route($this->redirectLink, $ticket->ticket)->withNotify($notify);
    }

    public function viewTicket($ticket)
    {
        $user = $this->user;
        $column = $this->column;
        $pageTitle = 'View Ticket';
        $userId = 0;

        $myTicket = SupportTicket::where('ticket', $ticket)->orderBy('id', 'desc')->firstOrFail();

        if ($myTicket->$column > 0) {
            if ($user) {
                $userId = $user->id;
            } else {
                return to_route($this->userType.'.login');
            }
        }

        $myTicket = SupportTicket::where('ticket', $ticket)
            ->where($this->column, $userId)
            ->orderBy('id', 'desc')
            ->firstOrFail();

        $messages = SupportMessage::where('support_ticket_id', $myTicket->id)
            ->with('ticket', 'admin', 'attachments')
            ->latest()
            ->get();

        return view(($this->userType === 'user' ? 'frontend.user' : $this->userType).'.support.view', compact('myTicket', 'messages', 'pageTitle', 'user'));
    }

    public function replyTicket(Request $request, $id)
    {
        $user = $this->user;
        $userId = $user?->id ?? 0;
        $ticket = SupportTicket::where('id', $id)->firstOrFail();

        if ($this->userType === 'user') {
            if ($ticket->user_id > 0 && $userId != $ticket->user_id) {
                abort(403);
            }
            if ($ticket->user_id == 0 && ! in_array((string) $ticket->ticket, session()->get('guest_tickets', []), true)) {
                abort(403);
            }
        }

        $message = new SupportMessage;
        $request->merge(['reply_ticket' => 1]);
        $this->validation($request);

        $ticket->status = $this->userType !== 'admin' ? 2 : 1;
        $ticket->last_reply = Carbon::now();
        $ticket->save();

        $message->support_ticket_id = $ticket->id;
        if ($this->userType === 'admin') {
            $message->admin_id = $user->id;
        }
        $message->message = $request->message;
        $message->save();

        if ($request->hasFile('attachments')) {
            $uploadAttachments = $this->storeSupportAttachments($message->id);
            if ($uploadAttachments != 200) {
                return back()->withNotify($uploadAttachments);
            }
        }

        if ($this->userType === 'admin') {
            $createLog = false;
            $recipient = $ticket;
            if ($ticket->user_id != 0 && $ticket->user) {
                $createLog = true;
                $recipient = $ticket->user;
            }

            notify($recipient, 'ADMIN_SUPPORT_REPLY', [
                'ticket_id' => $ticket->ticket,
                'ticket_subject' => $ticket->subject,
                'reply' => $request->message,
                'link' => route('ticket.view', $ticket->ticket),
            ], null, $createLog);
        }

        $notify[] = ['success', 'Support ticket replied successfully!'];

        return back()->withNotify($notify);
    }

    protected function storeSupportAttachments($messageId)
    {
        $path = getFilePath('ticket');

        if (! is_array($this->files)) {
            return 200;
        }

        foreach ($this->files as $file) {
            try {
                $attachment = new SupportAttachment;
                $attachment->support_message_id = $messageId;
                $attachment->attachment = fileUploader($file, $path);
                $attachment->save();
            } catch (\Throwable) {
                $notify[] = ['error', 'File could not upload'];

                return $notify;
            }
        }

        return 200;
    }

    protected function validation($request): void
    {
        $this->maxSize = 2;
        $this->files = $request->file('attachments');

        $request->validate([
            'attachments' => [
                'nullable',
                'array',
                'max:5',
                function ($attribute, $value, $fail) {
                    if (! is_array($this->files)) {
                        return;
                    }
                    foreach ($this->files as $file) {
                        if (! $file) {
                            continue;
                        }
                        $ext = strtolower((string) $file->getClientOriginalExtension());
                        if (($file->getSize() / 1048576) > $this->maxSize) {
                            return $fail("Maximum {$this->maxSize} MB file size allowed!");
                        }
                        if (! in_array($ext, $this->allowedExtension, true)) {
                            return $fail('Only png, jpg, jpeg, pdf, doc, docx files are allowed');
                        }
                    }
                },
            ],
            'name' => 'required_without:reply_ticket|max:255',
            'email' => 'required_without:reply_ticket|email|max:255',
            'subject' => 'required_without:reply_ticket|max:255',
            'priority' => 'required_without:reply_ticket|in:1,2,3',
            'message' => 'required',
        ]);
    }

    public function closeTicket($ticket)
    {
        $user = $this->user ?? null;
        $ticket = SupportTicket::where('id', $ticket)->firstOrFail();

        if (! auth('admin')->check()) {
            $column = $this->column;
            if (! $user || $user->id != $ticket->$column) {
                abort(403);
            }
        }

        $ticket->status = 3;
        $ticket->save();
        $notify[] = ['success', 'Support ticket closed successfully!'];

        return back()->withNotify($notify);
    }

    public function ticketDownload($ticket_id)
    {
        try {
            $id = decrypt($ticket_id);
        } catch (DecryptException) {
            abort(404);
        }

        $attachment = SupportAttachment::with('supportMessage.ticket')->findOrFail($id);
        $ticket = $attachment->supportMessage?->ticket;

        if (! auth('admin')->check()) {
            $user = $this->user ?? auth()->user();
            $isOwner = $user && $ticket && (int) $ticket->user_id === (int) $user->id;
            $isGuestOwner = $ticket && (int) $ticket->user_id === 0
                && in_array((string) $ticket->ticket, session()->get('guest_tickets', []), true);

            if (! $isOwner && ! $isGuestOwner) {
                abort(403);
            }
        }

        $file = basename((string) $attachment->attachment);
        $fullPath = public_path(getFilePath('ticket').'/'.$file);
        if (! is_file($fullPath)) {
            abort(404);
        }

        $title = slug($ticket?->subject ?? 'attachment');
        $ext = pathinfo($file, PATHINFO_EXTENSION);

        return response()->download($fullPath, $title.'.'.$ext);
    }
}
