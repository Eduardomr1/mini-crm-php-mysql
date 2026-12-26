<?php
declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Security;

final class SecurityTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testEscapesHtmlAndQuotesAgainstXss(): void
    {
        $raw = '<script>alert("xss")</script>\'&';
        $escaped = Security::e($raw);

        $this->assertSame('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;&#039;&amp;', $escaped);
        $this->assertSame('', Security::e(null));
    }

    public function testCsrfTokenGenerationAndVerification(): void
    {
        $token = Security::csrfToken();

        $this->assertSame(64, strlen($token));
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $token);
        $this->assertSame($token, Security::csrfToken());
        $this->assertTrue(Security::verifyCsrfToken($token));
        $this->assertFalse(Security::verifyCsrfToken('invalid-token'));
        $this->assertFalse(Security::verifyCsrfToken(''));
        $this->assertFalse(Security::verifyCsrfToken(null));
    }

    public function testCsrfVerificationFailsWhenSessionTokenMissing(): void
    {
        $_SESSION = [];
        $this->assertFalse(Security::verifyCsrfToken('anything'));
    }

    public function testCsrfFieldRendersHiddenInputWithCurrentToken(): void
    {
        $token = Security::csrfToken();
        $field = Security::csrfField();

        $this->assertSame(
            '<input type="hidden" name="csrf_token" value="' . $token . '">',
            $field
        );
    }

    public function testIsHttpsDetectsTlsVariants(): void
    {
        $this->assertFalse(Security::isHttps([]));
        $this->assertFalse(Security::isHttps(['HTTPS' => 'off', 'SERVER_PORT' => 80]));
        $this->assertTrue(Security::isHttps(['HTTPS' => 'on']));
        $this->assertTrue(Security::isHttps(['SERVER_PORT' => 443]));
        $this->assertTrue(Security::isHttps(['HTTP_X_FORWARDED_PROTO' => 'https']));
    }

    public function testSecurityHeadersContainRequiredProtections(): void
    {
        $headers = Security::getSecurityHeaders();

        $this->assertSame('DENY', $headers['X-Frame-Options']);
        $this->assertSame('nosniff', $headers['X-Content-Type-Options']);
        $this->assertSame('strict-origin-when-cross-origin', $headers['Referrer-Policy']);
        $this->assertArrayHasKey('Permissions-Policy', $headers);
        $this->assertStringContainsString("default-src 'self'", $headers['Content-Security-Policy']);
        $this->assertStringContainsString("frame-ancestors 'none'", $headers['Content-Security-Policy']);
    }
}
