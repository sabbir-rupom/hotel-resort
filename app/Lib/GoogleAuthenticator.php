<?php

namespace App\Lib;

use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Exception;

class GoogleAuthenticator
{
    protected $_codeLength = 6;

    public function createSecret($secretLength = 16)
    {
        $validChars = $this->_getBase32LookupTable();

        if ($secretLength < 16 || $secretLength > 128) {
            throw new Exception('Bad secret length');
        }

        $rnd = random_bytes($secretLength);
        $secret = '';
        for ($i = 0; $i < $secretLength; $i++) {
            $secret .= $validChars[ord($rnd[$i]) & 31];
        }

        return $secret;
    }

    public function getCode($secret, $timeSlice = null)
    {
        if ($timeSlice === null) {
            $timeSlice = floor(time() / 30);
        }

        $secretkey = $this->_base32Decode($secret);
        $time = chr(0).chr(0).chr(0).chr(0).pack('N*', $timeSlice);
        $hm = hash_hmac('SHA1', $time, $secretkey, true);
        $offset = ord(substr($hm, -1)) & 0x0F;
        $hashpart = substr($hm, $offset, 4);

        $value = unpack('N', $hashpart);
        $value = $value[1] & 0x7FFFFFFF;
        $modulo = 10 ** $this->_codeLength;

        return str_pad((string) ($value % $modulo), $this->_codeLength, '0', STR_PAD_LEFT);
    }

    /**
     * Generate a local SVG data-URI QR code for TOTP setup (replaces deprecated Google Charts API).
     */
    public function getQRCodeGoogleUrl($name, $secret, $title = null, $params = []): string
    {
        $otpAuthUrl = 'otpauth://totp/'.rawurlencode((string) $name).'?secret='.rawurlencode((string) $secret);
        if (isset($title) && $title !== '') {
            $otpAuthUrl .= '&issuer='.rawurlencode((string) $title);
        }

        $options = new QROptions([
            'outputType' => QROutputInterface::MARKUP_SVG,
            'outputBase64' => true,
        ]);

        return (new QRCode($options))->render($otpAuthUrl);
    }

    public function verifyCode($secret, $code, $discrepancy = 1, $currentTimeSlice = null): bool
    {
        if ($currentTimeSlice === null) {
            $currentTimeSlice = floor(time() / 30);
        }

        if (strlen((string) $code) !== $this->_codeLength) {
            return false;
        }

        for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
            $calculatedCode = $this->getCode($secret, $currentTimeSlice + $i);
            if (hash_equals($calculatedCode, (string) $code)) {
                return true;
            }
        }

        return false;
    }

    public function setCodeLength($length)
    {
        $this->_codeLength = (int) $length;

        return $this;
    }

    protected function _base32Decode($secret)
    {
        if (empty($secret)) {
            return '';
        }

        $base32chars = $this->_getBase32LookupTable();
        $base32charsFlipped = array_flip($base32chars);

        $paddingCharCount = substr_count($secret, $base32chars[32]);
        $allowedValues = [6, 4, 3, 1, 0];
        if (! in_array($paddingCharCount, $allowedValues, true)) {
            return false;
        }
        for ($i = 0; $i < 4; $i++) {
            if (
                $paddingCharCount == $allowedValues[$i] &&
                substr($secret, -($allowedValues[$i])) != str_repeat($base32chars[32], $allowedValues[$i])
            ) {
                return false;
            }
        }
        $secret = str_replace('=', '', $secret);
        $secret = str_split($secret);
        $binaryString = '';
        $count = count($secret);
        for ($i = 0; $i < $count; $i += 8) {
            $x = '';
            if (! in_array($secret[$i], $base32chars, true)) {
                return false;
            }
            for ($j = 0; $j < 8; $j++) {
                $char = $secret[$i + $j] ?? null;
                $val = ($char !== null && isset($base32charsFlipped[$char])) ? (string) $base32charsFlipped[$char] : '0';
                $x .= str_pad(base_convert($val, 10, 2), 5, '0', STR_PAD_LEFT);
            }
            $eightBits = str_split($x, 8);
            foreach ($eightBits as $bits) {
                $binaryString .= (($y = chr((int) base_convert($bits, 2, 10))) || ord($y) === 48) ? $y : '';
            }
        }

        return $binaryString;
    }

    protected function _getBase32LookupTable(): array
    {
        return [
            'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H',
            'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P',
            'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X',
            'Y', 'Z', '2', '3', '4', '5', '6', '7',
            '=',
        ];
    }
}
