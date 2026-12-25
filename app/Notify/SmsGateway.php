<?php

namespace App\Notify;

use Exception;
use Illuminate\Support\Facades\Http;
use Twilio\Rest\Client;

class SmsGateway
{
    public static function twilio($to, $fromName, $message, $credentials): void
    {
        $accountSid = $credentials->twilio->account_sid;
        $authToken = $credentials->twilio->auth_token;
        $twilioNumber = $credentials->twilio->from;

        $recipient = '+'.ltrim((string) $to, '+');

        $client = new Client($accountSid, $authToken);
        $client->messages->create($recipient, [
            'from' => $twilioNumber,
            'body' => $message,
        ]);
    }

    public static function sslcommerz($to, $fromName, $message, $credentials): void
    {
        $params = [
            'api_token' => $credentials->sslcommerz->api_token,
            'sid' => $credentials->sslcommerz->secret_id,
            'sms' => $message,
            'msisdn' => $to,
            'csms_id' => date('Ymd-').random_int(10000, 99999),
        ];

        $response = callApi($credentials->sslcommerz->api_url, json_encode($params));
        $decoded = $response ? json_decode($response, true) : null;

        if (isset($decoded['status']) && strtolower((string) $decoded['status']) === 'failed') {
            throw new Exception($decoded['error_message'] ?? 'SMS sending failed.');
        }
    }

    public static function custom($to, $fromName, $message, $credentials): void
    {
        $credential = $credentials->custom;
        $method = strtolower((string) ($credential->method ?? 'post'));
        $shortCodes = [
            '{{message}}' => (string) $message,
            '{{number}}' => (string) $to,
        ];

        $bodyNames = $credential->body->name ?? [];
        $bodyValues = $credential->body->value ?? [];
        $body = count($bodyNames) === count($bodyValues) && count($bodyNames) > 0
            ? array_combine($bodyNames, $bodyValues)
            : [];

        foreach ($body as $key => $value) {
            $body[$key] = strtr((string) $value, $shortCodes);
        }

        $headerNames = $credential->headers->name ?? [];
        $headerValues = $credential->headers->value ?? [];
        $headers = count($headerNames) === count($headerValues) && count($headerNames) > 0
            ? array_combine($headerNames, $headerValues)
            : [];

        $request = Http::timeout(15)->withHeaders($headers);

        if ($method === 'get') {
            $request->get($credential->url, $body);
        } else {
            $request->asForm()->post($credential->url, $body);
        }
    }
}
