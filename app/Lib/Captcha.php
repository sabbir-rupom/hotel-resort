<?php

namespace App\Lib;

use App\Models\Extension;
use Illuminate\Support\Facades\Http;

class Captcha
{
    public static function reCaptcha(): ?string
    {
        $reCaptcha = Extension::where('act', 'google-recaptcha2')->where('status', 1)->first();

        return $reCaptcha ? $reCaptcha->generateScript() : null;
    }

    public static function customCaptcha($width = '100%', $height = 46, $bgColor = '#003'): string
    {
        $captcha = Extension::where('act', 'custom-captcha')->where('status', 1)->first();
        if (! $captcha) {
            return '';
        }

        $code = (string) random_int(100000, 999999);
        $nonce = bin2hex(random_bytes(16));
        $secretKey = (string) ($captcha->shortcode->random_key->value ?? config('app.key'));
        $captchaSecret = hash_hmac('sha256', $code.'|'.$nonce, $secretKey);

        session()->put('custom_captcha', [
            'secret' => $captchaSecret,
            'nonce' => $nonce,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        $textColor = '#'.ltrim((string) (gs()->color_base ?: 'ffffff'), '#');
        $imgDataUri = self::renderSvgCaptcha($code, (int) $height, (string) $bgColor, $textColor);

        $ret = '<div style="height: '.(int) $height.'px; width: '.e((string) $width).'; overflow: hidden; border-radius: 4px;">';
        $ret .= '<img src="'.$imgDataUri.'" alt="Captcha" style="width: 100%; height: 100%; object-fit: cover; display: block; user-select: none;">';
        $ret .= '</div>';
        $ret .= '<input type="hidden" name="captcha_secret" value="'.e($captchaSecret).'">';

        return $ret;
    }

    protected static function renderSvgCaptcha(string $code, int $height, string $bgColor, string $textColor): string
    {
        $svgWidth = 240;
        $svgHeight = max(36, $height);
        $chars = str_split($code);
        $noiseLines = '';
        for ($i = 0; $i < 6; $i++) {
            $x1 = random_int(0, $svgWidth);
            $y1 = random_int(0, $svgHeight);
            $x2 = random_int(0, $svgWidth);
            $y2 = random_int(0, $svgHeight);
            $noiseLines .= sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-opacity="0.35" stroke-width="1.5"/>',
                $x1,
                $y1,
                $x2,
                $y2,
                htmlspecialchars($textColor, ENT_QUOTES, 'UTF-8')
            );
        }

        $textNodes = '';
        $step = (int) ($svgWidth / (count($chars) + 1));
        foreach ($chars as $idx => $char) {
            $x = $step * ($idx + 1) + random_int(-4, 4);
            $y = (int) ($svgHeight * 0.68) + random_int(-3, 3);
            $rot = random_int(-25, 25);
            $textNodes .= sprintf(
                '<text x="%d" y="%d" fill="%s" font-family="monospace" font-size="%d" font-weight="bold" text-anchor="middle" transform="rotate(%d %d %d)">%s</text>',
                $x,
                $y,
                htmlspecialchars($textColor, ENT_QUOTES, 'UTF-8'),
                max(18, (int) ($svgHeight * 0.56)),
                $rot,
                $x,
                $y,
                htmlspecialchars($char, ENT_QUOTES, 'UTF-8')
            );
        }

        $svg = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d"><rect width="100%%" height="100%%" fill="%s"/>%s%s</svg>',
            $svgWidth,
            $svgHeight,
            $svgWidth,
            $svgHeight,
            htmlspecialchars($bgColor, ENT_QUOTES, 'UTF-8'),
            $noiseLines,
            $textNodes
        );

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    public static function verify(): bool
    {
        return self::verifyGoogleCaptcha() && self::verifyCustomCaptcha();
    }

    public static function verifyGoogleCaptcha(): bool
    {
        $googleCaptcha = Extension::where('act', 'google-recaptcha2')->where('status', 1)->first();
        if (! $googleCaptcha) {
            return true;
        }

        $token = (string) request()->input('g-recaptcha-response', '');
        if ($token === '') {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => (string) ($googleCaptcha->shortcode->secret_key->value ?? ''),
                'response' => $token,
                'remoteip' => getRealIP(),
            ]);

            return (bool) ($response->json('success') ?? false);
        } catch (\Throwable) {
            return false;
        }
    }

    public static function verifyCustomCaptcha(): bool
    {
        $customCaptcha = Extension::where('act', 'custom-captcha')->where('status', 1)->first();
        if (! $customCaptcha) {
            return true;
        }

        $stored = session()->pull('custom_captcha');
        if (! is_array($stored) || empty($stored['secret']) || empty($stored['nonce'])) {
            return false;
        }

        if (($stored['expires_at'] ?? 0) < now()->timestamp) {
            return false;
        }

        $submittedCode = trim((string) request()->input('captcha', ''));
        $submittedSecret = (string) request()->input('captcha_secret', '');
        $secretKey = (string) ($customCaptcha->shortcode->random_key->value ?? config('app.key'));
        $expectedSecret = hash_hmac('sha256', $submittedCode.'|'.$stored['nonce'], $secretKey);

        return hash_equals($stored['secret'], $submittedSecret)
            && hash_equals($expectedSecret, $submittedSecret);
    }
}
