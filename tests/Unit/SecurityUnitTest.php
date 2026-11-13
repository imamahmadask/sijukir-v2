<?php

namespace Tests\Unit;

use App\Http\Middleware\DecryptJson;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class SecurityUnitTest extends TestCase
{
    /**
     * Test that SecurityHeaders middleware adds all essential security headers.
     */
    public function test_security_headers_are_present(): void
    {
        $middleware = new SecurityHeaders;
        $request = Request::create('/test-security', 'GET');

        $response = $middleware->handle($request, function () {
            return new Response('OK');
        });

        $this->assertSame('SAMEORIGIN', $response->headers->get('X-Frame-Options'));
        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        $this->assertSame('1; mode=block', $response->headers->get('X-XSS-Protection'));
        $this->assertSame('strict-origin-when-cross-origin', $response->headers->get('Referrer-Policy'));
        $this->assertNotEmpty($response->headers->get('Permissions-Policy'));
    }

    /**
     * Test that DecryptJson middleware rejects invalid non-hex payloads with 400.
     */
    public function test_decrypt_json_rejects_invalid_hex(): void
    {
        $middleware = new DecryptJson;
        $request = Request::create('/api/receive-notification', 'POST', [], [], [], [], 'invalid-non-hex-payload!');

        $response = $middleware->handle($request, function () {
            return new Response('OK');
        });

        $this->assertSame(400, $response->getStatusCode());
    }

    /**
     * Test that TrustProxies is hardened to localhost and Cloudflare CIDR ranges instead of wildcard.
     */
    public function test_trusted_proxies_are_hardened_and_not_wildcard(): void
    {
        $appFile = file_get_contents(base_path('bootstrap/app.php'));

        $this->assertIsString($appFile);
        $this->assertStringNotContainsString("trustProxies(at: '*')", $appFile);
        $this->assertStringContainsString('127.0.0.1', $appFile);
        $this->assertStringContainsString('173.245.48.0/20', $appFile);
        $this->assertStringContainsString('2400:cb00::/32', $appFile);
    }
}
