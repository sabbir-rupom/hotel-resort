<?php

namespace App\Notify;

use App\Models\AdminNotification;
use App\Models\NotificationLog;
use App\Models\NotificationTemplate;

class NotifyProcess
{
    public $templateName;

    public $shortCodes;

    public $user;

    public $setting;

    protected $statusField;

    protected $globalTemplate;

    protected $body;

    public $template;

    public $message;

    public $createLog;

    public $notifyConfig;

    public $subject;

    public $receiverName;

    public $userColumn;

    protected $toAddress;

    protected $finalMessage;

    protected function prevConfiguration()
    {
        // Implemented by subclasses.
    }

    protected function getMessage()
    {
        $this->prevConfiguration();
        $this->setSetting();

        $body = $this->body;
        $user = $this->user;
        $globalTemplate = $this->globalTemplate;

        $template = NotificationTemplate::where('act', $this->templateName)
            ->where($this->statusField, 1)
            ->first();
        $this->template = $template;

        if (! $this->template && $this->templateName) {
            return false;
        }

        $globalWrapper = (string) ($this->setting->$globalTemplate ?? '');
        if ($globalWrapper === '') {
            $globalWrapper = '{{message}}';
        }

        if ($user && $template) {
            $message = $this->replaceShortCode(
                (string) ($user->fullname ?? $this->receiverName ?? ''),
                (string) ($user->username ?? ''),
                $globalWrapper,
                (string) ($template->$body ?? '')
            );
        } else {
            $message = $this->replaceShortCode(
                (string) ($this->receiverName ?? ''),
                (string) ($this->toAddress ?? ''),
                $globalWrapper,
                (string) ($this->message ?? '')
            );
        }

        if (is_array($this->shortCodes)) {
            foreach ($this->shortCodes as $code => $value) {
                $message = str_replace('{{'.$code.'}}', (string) $value, $message);
            }
        }

        $this->getSubject();
        $this->finalMessage = $message;

        return $message;
    }

    protected function replaceShortCode(string $name, string $username, string $template, string $body): string
    {
        $message = str_replace('{{fullname}}', $name, $template);
        $message = str_replace('{{username}}', $username, $message);
        $message = str_replace('{{message}}', $body, $message);

        return $message;
    }

    protected function getSubject(): void
    {
        if ($this->template) {
            $subject = (string) ($this->template->subject ?? $this->template->subj ?? '');
            if (is_array($this->shortCodes)) {
                foreach ($this->shortCodes as $code => $value) {
                    $subject = str_replace('{{'.$code.'}}', (string) $value, $subject);
                }
            }
            $this->subject = $subject;
        }
    }

    protected function setSetting(): void
    {
        if (! $this->setting) {
            $this->setting = gs();
        }
    }

    public function createErrorLog($message): void
    {
        $adminNotification = new AdminNotification;
        $adminNotification->user_id = null;
        $adminNotification->title = (string) $message;
        $adminNotification->click_url = '#';
        $adminNotification->save();
    }

    public function createLog(string $type): void
    {
        if (! $this->user || ! $this->createLog) {
            return;
        }

        $notifyConfig = $this->notifyConfig;
        $config = $this->setting->$notifyConfig ?? null;
        $log = new NotificationLog;

        $allowedColumns = ['user_id', 'admin_id', 'receptionist_id'];
        if ($this->userColumn && in_array($this->userColumn, $allowedColumns, true) && ! empty($this->user->id)) {
            $log->{$this->userColumn} = $this->user->id;
        }

        $log->notification_type = $type;
        $log->sender = is_object($config) ? ($config->name ?? null) : null;
        $log->sent_from = $type === 'sms'
            ? ($this->setting->sms_from ?? '')
            : ($this->setting->email_from ?? '');
        $log->sent_to = (string) ($this->toAddress ?? $this->user->email ?? '');
        $log->subject = $this->subject;
        $log->message = $type === 'email' ? (string) $this->finalMessage : strip_tags((string) $this->finalMessage);
        $log->save();
    }
}
