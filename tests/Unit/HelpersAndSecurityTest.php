<?php

namespace Tests\Unit;

use App\Lib\GoogleAuthenticator;
use Tests\TestCase;

class HelpersAndSecurityTest extends TestCase
{
    public function test_sanitize_html_strips_xss_and_preserves_safe_markup(): void
    {
        $dirty = '<p class="lead">Welcome <strong>Guest</strong></p><script>alert("xss")</script><img src="x" onerror="alert(1)"><a href="javascript:alert(1)">Bad</a>';
        $clean = sanitizeHtml($dirty);

        $this->assertStringContainsString('<p class="lead">Welcome <strong>Guest</strong></p>', $clean);
        $this->assertStringNotContainsString('<script>', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }

    public function test_few_words_and_slugify_do_not_hang_on_long_spaceless_strings(): void
    {
        $longWord = str_repeat('a', 200);
        $truncated = fewWords($longWord, 50);

        $this->assertSame(50, mb_strlen($truncated));
        $this->assertSame(50, strlen(slugify($longWord, 50)));
    }

    public function test_crypto_qr_and_google_authenticator_generate_local_svg_data_uris(): void
    {
        $qr = cryptoQR('0x1234567890abcdef');
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $qr);
        $this->assertStringNotContainsString('chart.googleapis.com', $qr);

        $ga = new GoogleAuthenticator;
        $secret = $ga->createSecret();
        $totpQr = $ga->getQRCodeGoogleUrl('guest@example.com', $secret, 'HotelBooking');

        $this->assertStringStartsWith('data:image/svg+xml;base64,', $totpQr);
        $this->assertStringNotContainsString('chart.googleapis.com', $totpQr);
        $this->assertTrue($ga->verifyCode($secret, $ga->getCode($secret)));
    }

    public function test_show_amount_and_hex2rgb_handle_edge_cases(): void
    {
        $this->assertSame('100', showAmount(100, 0, true, true));
        $this->assertSame('0.00', showAmount(null));
        $this->assertSame('62, 183, 79', hex2rgb('3EB74F'));
        $this->assertSame('62, 183, 79', hex2rgb('#3EB74F'));
        $this->assertSame('62, 183, 79', hex2rgb(null));
    }
}
