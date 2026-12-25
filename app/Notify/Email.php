<?php

namespace App\Notify;

use App\Mail\GeneralMail;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Sendgrid\Transport\SendgridApiTransport;
use Symfony\Component\Mailer\Mailer as SymfonyMailer;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email as SymfonyEmail;
use Throwable;

class Email extends NotifyProcess
{
    public $email;

    public function __construct()
    {
        $this->statusField = 'email_status';
        $this->body = 'email_body';
        $this->globalTemplate = 'email_template';
        $this->notifyConfig = 'mail_config';
    }

    public function send()
    {
        $message = $this->getMessage();
        if (($this->setting->en ?? false) && $message) {
            $mailConfig = $this->setting->mail_config ?? null;
            $methodName = is_object($mailConfig) ? ($mailConfig->name ?? 'smtp') : 'smtp';

            try {
                $method = $this->mailMethods($methodName);
                $this->$method();
                $this->createLog('email');
            } catch (Throwable $e) {
                $this->createErrorLog($e->getMessage());
                session()->flash('mail_error', $e->getMessage());
            }
        }
    }

    protected function mailMethods(string $name): string
    {
        $methods = [
            'php' => 'sendPhpMail',
            'smtp' => 'sendSmtpMail',
            'sendgrid' => 'sendSendGridMail',
            'mailjet' => 'sendSmtpMail',
        ];

        if (! isset($methods[$name])) {
            throw new Exception("Unsupported mail transport: {$name}");
        }

        return $methods[$name];
    }

    protected function sendPhpMail(): void
    {
        $this->sendSmtpMail();
    }

    protected function sendSmtpMail(): void
    {
        $mailable = new GeneralMail(
            (string) $this->finalMessage,
            is_array($this->shortCodes) ? $this->shortCodes : [],
            (string) ($this->subject ?? '')
        );

        $mailConfig = $this->setting->mail_config ?? null;

        // When Mail::fake() is active or DB SMTP host is not configured, use default Laravel Mailer.
        if (
            app()->runningUnitTests()
            || ! is_object($mailConfig)
            || ($mailConfig->name ?? '') !== 'smtp'
            || empty($mailConfig->host)
        ) {
            Mail::to($this->getRecipients())->send($mailable);

            return;
        }

        $mailer = Mail::build([
            'transport' => 'smtp',
            'host' => $mailConfig->host,
            'port' => (int) ($mailConfig->port ?? 587),
            'scheme' => ($mailConfig->enc ?? '') === 'ssl' ? 'smtps' : 'smtp',
            'username' => $mailConfig->username ?? null,
            'password' => $mailConfig->password ?? null,
            'from' => [
                'address' => $this->setting->email_from ?? config('mail.from.address'),
                'name' => $this->setting->site_name ?? config('mail.from.name'),
            ],
        ]);

        $mailer->to($this->getRecipients())->send($mailable);
    }

    private function getRecipients(): Collection
    {
        if (is_array($this->user)) {
            return collect($this->user)->pluck('email')->filter()->values();
        }

        return collect([$this->email ?? ($this->user->email ?? null)])->filter()->values();
    }

    protected function sendSendGridMail(): void
    {
        $general = $this->setting;
        $apiKey = (string) ($general->mail_config->appkey ?? '');
        if ($apiKey === '') {
            throw new Exception('SendGrid API key is not configured.');
        }

        if (app()->runningUnitTests()) {
            $this->sendSmtpMail();

            return;
        }

        $transport = new SendgridApiTransport($apiKey);
        $mailer = new SymfonyMailer($transport);

        $fromAddress = (string) ($general->email_from ?: config('mail.from.address'));
        $fromName = (string) ($general->site_name ?: config('mail.from.name'));

        $email = (new SymfonyEmail)
            ->from(new Address($fromAddress, $fromName))
            ->to(new Address((string) $this->email, (string) ($this->receiverName ?? '')))
            ->subject((string) ($this->subject ?: 'Notification'))
            ->html((string) $this->finalMessage);

        $mailer->send($email);
    }

    protected function prevConfiguration(): void
    {
        if (is_object($this->user)) {
            $this->email = $this->user->email ?? null;
            $this->receiverName = $this->user->fullname ?? ($this->user->name ?? '');
        }
        $this->toAddress = $this->email;
    }
}
