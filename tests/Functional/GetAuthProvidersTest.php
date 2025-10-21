<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\BaseApiTestCase;

class GetAuthProvidersTest extends BaseApiTestCase
{
    public function testGetAuthProvidersReturnsGoogleProviderWithAuthUrl(): void
    {
        $client = static::createClient();

        $response = $client->request('GET', '/api/auth/providers');

        $this->assertResponseStatusCodeSame(200);

        $data = $response->toArray();
        $this->assertArrayHasKey('providers', $data);
        $this->assertArrayHasKey('google', $data['providers']);

        $googleProvider = $data['providers']['google'];

        $this->assertArrayHasKey('name', $googleProvider);
        $this->assertEquals('Google', $googleProvider['name']);

        $this->assertArrayHasKey('auth_url', $googleProvider);
        $this->assertNotEmpty($googleProvider['auth_url']);
        $this->assertIsString($googleProvider['auth_url']);

        $this->assertArrayHasKey('callback_url', $googleProvider);
        $this->assertStringContainsString('api/connect/google', $googleProvider['callback_url']);
    }
}
