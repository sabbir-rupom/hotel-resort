<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use App\Models\Setting;
use App\Notify\Sms;
use App\Services\DB\SettingsService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function global()
    {
        $pageTitle = 'Global Template for Notification';

        return view('admin.notification.global_template', compact('pageTitle'));
    }

    public function globalUpdate(Request $request)
    {
        $request->validate([
            'email_from' => 'required|email|string|max:40',
            'sms_from' => 'required|string|max:40',
            'email_template' => 'required',
            'sms_body' => 'required',
        ]);

        Setting::updateArray($request->except('_token'));

        $notify[] = ['success', 'Global notification settings updated successfully'];

        return back()->withNotify($notify);
    }

    public function templates()
    {
        $pageTitle = 'Notification Templates';
        $templates = NotificationTemplate::orderBy('name')->get();

        return view('admin.notification.templates', compact('pageTitle', 'templates'));
    }

    public function templateEdit($id)
    {
        $template = NotificationTemplate::findOrFail($id);
        $pageTitle = $template->name;

        return view('admin.notification.edit', compact('pageTitle', 'template'));
    }

    public function templateUpdate(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'email_body' => 'required',
            'sms_body' => 'required',
        ]);
        $template = NotificationTemplate::findOrFail($id);
        $template->subj = $request->subject;
        $template->email_body = $request->email_body;
        $template->email_status = $request->email_status ? 1 : 0;
        $template->sms_body = $request->sms_body;
        $template->sms_status = $request->sms_status ? 1 : 0;
        $template->save();

        $notify[] = ['success', 'Notification template updated successfully'];

        return back()->withNotify($notify);
    }

    public function emailSetting()
    {
        $pageTitle = 'Email Notification Settings';

        return view('admin.notification.email_setting', compact('pageTitle'));
    }

    public function emailSettingUpdate(Request $request)
    {
        $request->validate([
            'email_method' => 'required|in:php,smtp,sendgrid,mailjet',
            'host' => 'required_if:email_method,smtp',
            'port' => 'required_if:email_method,smtp',
            'username' => 'required_if:email_method,smtp',
            'password' => 'required_if:email_method,smtp',
            'enc' => 'required_if:email_method,smtp',
            'appkey' => 'required_if:email_method,sendgrid',
            'public_key' => 'required_if:email_method,mailjet',
            'secret_key' => 'required_if:email_method,mailjet',
        ], [
            'host.required_if' => ':attribute is required for SMTP configuration',
            'port.required_if' => ':attribute is required for SMTP configuration',
            'username.required_if' => ':attribute is required for SMTP configuration',
            'password.required_if' => ':attribute is required for SMTP configuration',
            'enc.required_if' => ':attribute is required for SMTP configuration',
            'appkey.required_if' => ':attribute is required for SendGrid configuration',
            'public_key.required_if' => ':attribute is required for Mailjet configuration',
            'secret_key.required_if' => ':attribute is required for Mailjet configuration',
        ]);

        (new SettingsService)->updateEmailSettings($request);

        $notify[] = ['success', 'Email settings updated successfully'];

        return back()->withNotify($notify);
    }

    public function emailTest(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $general = gs();
        $config = $general->mail_config;
        $receiverName = auth('admin')->user()->name;
        $subject = strtoupper($config->name).' Configuration Success';
        $message = 'Your email notification setting is configured successfully for '.$general->site_name;

        if ($general->en) {
            $user = [
                'username' => $request->email,
                'email' => $request->email,
                'fullname' => $receiverName,
            ];
            notify($user, 'DEFAULT', [
                'subject' => $subject,
                'message' => $message,
            ], ['email']);
        } else {
            $notify[] = ['info', 'Please enable from general settings'];
            $notify[] = ['error', 'Your email notification is disabled'];

            return back()->withNotify($notify);
        }

        if (session('mail_error')) {
            $notify[] = ['error', session('mail_error')];
        } else {
            $notify[] = ['success', 'Email sent to '.$request->email.' successfully'];
        }

        return redirect()->route('admin.setting.notification.email')->withNotify($notify);
    }

    public function smsSetting()
    {
        $pageTitle = 'SMS Notification Settings';

        return view('admin.notification.sms_setting', compact('pageTitle'));
    }

    public function smsSettingUpdate(Request $request)
    {
        $request->validate([
            'sms_method' => 'required|in:twilio,custom,sslcommerz',
            'account_sid' => 'required_if:sms_method,twilio',
            'auth_token' => 'required_if:sms_method,twilio',
            'from' => 'required_if:sms_method,twilio',
            'custom_api_method' => 'required_if:sms_method,custom|in:get,post',
            'custom_api_url' => 'required_if:sms_method,custom',
            'api_token' => 'required_if:sms_method,sslcommerz',
            'secret_id' => 'required_if:sms_method,sslcommerz',
            'csms_id' => 'required_if:sms_method,sslcommerz',
            'api_url' => 'required_if:sms_method,sslcommerz|url',
        ]);

        $data = [
            'name' => $request->sms_method,
            'twilio' => [
                'account_sid' => $request->account_sid,
                'auth_token' => $request->auth_token,
                'from' => $request->from,
            ],
            'sslcommerz' => [
                'api_token' => $request->api_token,
                'secret_id' => $request->secret_id,
                'api_url' => $request->api_url,
                'csms_id' => $request->csms_id,
            ],
            'custom' => [
                'method' => $request->custom_api_method,
                'url' => $request->custom_api_url,
                'headers' => [
                    'name' => $request->custom_header_name ?? [],
                    'value' => $request->custom_header_value ?? [],
                ],
                'body' => [
                    'name' => $request->custom_body_name ?? [],
                    'value' => $request->custom_body_value ?? [],
                ],
            ],
        ];

        Setting::saveOption('sms_config', json_encode($data), 'json');

        $notify[] = ['success', 'Sms settings updated successfully'];

        return back()->withNotify($notify);
    }

    public function smsTest(Request $request)
    {
        $request->validate(['mobile' => 'required']);
        $general = gs();
        if (isset($general->sn) && isTrue($general->sn)) {
            $sendSms = new Sms;
            $sendSms->mobile = $request->mobile;
            $sendSms->receiverName = ' ';
            $sendSms->message = 'Your sms notification setting is configured successfully for '.$general->site_name;
            $sendSms->subject = ' ';
            $sendSms->send();
        } else {
            $notify[] = ['info', 'Please enable from general settings'];
            $notify[] = ['error', 'Your sms notification is disabled'];

            return back()->withNotify($notify);
        }

        if (session('sms_error')) {
            $notify[] = ['error', session('sms_error')];
        } else {
            $notify[] = ['success', 'SMS sent to '.$request->mobile.' successfully'];
        }

        return redirect()->route('admin.setting.notification.sms')->withNotify($notify);
    }
}
