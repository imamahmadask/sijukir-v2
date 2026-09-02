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
}
