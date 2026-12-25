<?php

namespace App\Http\Controllers\Gateway\PaypalSdk\PayPalHttp;

/**
 * Class Curl
 *
 * @see HttpClient
 */
class Curl
{
    protected $curl;

    public function __construct($curl = null)
    {

        if (is_null($curl)) {
            $curl = curl_init();
        }
        $this->curl = $curl;
    }

    public function setOpt($option, $value)
    {
        curl_setopt($this->curl, $option, $value);

        return $this;
    }

    public function close()
    {
        // curl_close() is deprecated in PHP 8.5; CurlHandle closes automatically when released.
        $this->curl = null;

        return $this;
    }

    public function exec()
    {
        return curl_exec($this->curl);
    }

    public function errNo()
    {
        return curl_errno($this->curl);
    }

    public function getInfo($option)
    {
        return curl_getinfo($this->curl, $option);
    }

    public function error()
    {
        return curl_error($this->curl);
    }
}
