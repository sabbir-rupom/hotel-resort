<?php

namespace App\Notify;

use Exception;
use Throwable;

class Sms extends NotifyProcess
{
    public $mobile;

    public function __construct()
    {
        $this->statusField = 'sms_status';
        $this->body = 'sms_body';
        $this->globalTemplate = 'sms_body';
        $this->notifyConfig = 'sms_config';
    }

    public function send()
    {
        $message = $this->getMessage();
        if (($this->setting->sn ?? false) && $message) {
            try {
                $gateway = $this->setting->sms_config->name ?? null;
                if (! $gateway || ! method_exists(SmsGateway::class, $gateway)) {
                    throw new Exception('Invalid SMS gateway configuration.');
                }

                if ($this->mobile) {
                    SmsGateway::$gateway(
                        $this->mobile,
                        $this->setting->sms_from ?? config('app.name'),
                        strip_tags((string) $message),
                        $this->setting->sms_config
                    );
                    $this->createLog('sms');
                }
            } catch (Throwable $e) {
                $this->createErrorLog('SMS Error: '.$e->getMessage());
                session()->flash('sms_error', 'API Error: '.$e->getMessage());
            }
        }
    }

    protected function prevConfiguration(): void
    {
        if (is_object($this->user)) {
            $this->mobile = $this->user->mobile ?? null;
            $this->receiverName = $this->user->fullname ?? ($this->user->name ?? '');
        }
        $this->toAddress = $this->mobile;
    }
}
