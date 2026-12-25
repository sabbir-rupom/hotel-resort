<?php

namespace App\Lib;

use Illuminate\Support\Facades\Http;

class CurlRequest
{
    public static function curlContent(string $url, ?array $header = null): string
    {
        $request = Http::timeout(15);

        if (! empty($header)) {
            $request = $request->withHeaders(self::normalizeHeaders($header));
        }

        return $request->get($url)->body();
    }

    public static function curlPostContent(string $url, $arr = null, ?array $header = null): string
    {
        $request = Http::timeout(15)->asForm();

        if (! empty($header)) {
            $request = $request->withHeaders(self::normalizeHeaders($header));
        }

        return $request->post($url, is_array($arr) ? $arr : [])->body();
    }

    private static function normalizeHeaders(array $headers): array
    {
        $normalized = [];
        foreach ($headers as $key => $value) {
            if (is_int($key) && is_string($value) && str_contains($value, ':')) {
                [$hKey, $hVal] = explode(':', $value, 2);
                $normalized[trim($hKey)] = trim($hVal);
            } elseif (is_string($key)) {
                $normalized[$key] = $value;
            }
        }

        return $normalized;
    }
}
