<?php

namespace App\Lib;

use Illuminate\Support\Facades\Http;

class ClientInfo
{
    public static function ipInfo(): array
    {
        $ip = getRealIP();

        $country = '';
        $city = '';
        $area = '';
        $code = '';
        $long = '';
        $lat = '';

        $isPrivate = ! filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        );

        if (! $isPrivate && ! app()->runningUnitTests()) {
            try {
                $response = Http::timeout(2)->get('http://www.geoplugin.net/json.gp', ['ip' => $ip]);
                if ($response->successful()) {
                    $json = $response->json();
                    $country = (string) ($json['geoplugin_countryName'] ?? '');
                    $city = (string) ($json['geoplugin_city'] ?? '');
                    $area = (string) ($json['geoplugin_areaCode'] ?? '');
                    $code = (string) ($json['geoplugin_countryCode'] ?? '');
                    $long = (string) ($json['geoplugin_longitude'] ?? '');
                    $lat = (string) ($json['geoplugin_latitude'] ?? '');
                }
            } catch (\Throwable) {
                // Gracefully degrade when offline or geolocation service is unreachable.
            }
        }

        return [
            'country' => $country ? [$country] : [],
            'city' => $city ? [$city] : [],
            'area' => $area ? [$area] : [],
            'code' => $code ? [$code] : [],
            'long' => $long ? [$long] : [],
            'lat' => $lat ? [$lat] : [],
            'ip' => $ip,
            'time' => date('Y-m-d h:i:s A'),
        ];
    }

    public static function osBrowser(): array
    {
        $userAgent = (string) (request()->userAgent() ?? ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        $osPlatform = 'Unknown OS Platform';
        $osArray = [
            '/windows nt 10/i' => 'Windows 10/11',
            '/windows nt 6.3/i' => 'Windows 8.1',
            '/windows nt 6.2/i' => 'Windows 8',
            '/windows nt 6.1/i' => 'Windows 7',
            '/windows nt 6.0/i' => 'Windows Vista',
            '/iphone/i' => 'iPhone',
            '/ipad/i' => 'iPad',
            '/ipod/i' => 'iPod',
            '/android/i' => 'Android',
            '/macintosh|mac os x/i' => 'macOS',
            '/ubuntu/i' => 'Ubuntu',
            '/linux/i' => 'Linux',
            '/blackberry/i' => 'BlackBerry',
            '/webos/i' => 'Mobile',
        ];
        foreach ($osArray as $regex => $value) {
            if (preg_match($regex, $userAgent)) {
                $osPlatform = $value;
                break;
            }
        }

        $browser = 'Unknown Browser';
        $browserArray = [
            '/edg|edge/i' => 'Edge',
            '/opr|opera/i' => 'Opera',
            '/chrome|crios/i' => 'Chrome',
            '/firefox|fxios/i' => 'Firefox',
            '/safari/i' => 'Safari',
            '/msie|trident/i' => 'Internet Explorer',
            '/mobile/i' => 'Handheld Browser',
        ];
        foreach ($browserArray as $regex => $value) {
            if (preg_match($regex, $userAgent)) {
                $browser = $value;
                break;
            }
        }

        return [
            'os_platform' => $osPlatform,
            'browser' => $browser,
        ];
    }
}
