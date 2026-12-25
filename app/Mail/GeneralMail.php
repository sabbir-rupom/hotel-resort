<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GeneralMail extends Mailable
{
    use Queueable, SerializesModels;

    protected string $messageContent;

    protected array $data;

    protected string $subjectLine;

    public function __construct(string $message, array $shortCodes = [], string $subjectLine = '')
    {
        $this->messageContent = $this->parseMessage($shortCodes, $message);
        $this->data = $shortCodes;
        $this->subjectLine = $subjectLine;
    }

    private function parseMessage(array $shortCodes, string $message): string
    {
        foreach ($shortCodes as $key => $value) {
            $message = str_replace('{{'.$key.'}}', (string) $value, $message);
        }

        return $message;
    }

    public function build()
    {
        $subject = $this->subjectLine !== ''
            ? $this->subjectLine
            : ($this->data['subject'] ?? 'Notification');

        return $this->subject($subject)
            ->view('template.mail.general', [
                'message' => $this->messageContent,
            ]);
    }
}
