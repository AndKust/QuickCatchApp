<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Domain\User\Entity\User;
use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\ValueObject\OAuthUserData;
use App\Domain\User\ValueObject\UserIdentity;
use App\Infrastructure\User\OAuth\OAuthAdapterFactory;
use App\Infrastructure\User\OAuth\OAuthAdapterInterface;
use App\Tests\BaseApiTestCase;

class GoogleCallbackTest extends BaseApiTestCase
{
    private function createMockFactory(OAuthUserData $userData): OAuthAdapterFactory
    {
        $mockAdapter = $this->createMock(OAuthAdapterInterface::class);
        $mockAdapter->method('getUserData')
            ->willReturn($userData);
        $mockAdapter->method('getProviderName')
            ->willReturn(AuthProvider::GOOGLE);

        $mockFactory = $this->createMock(OAuthAdapterFactory::class);
        $mockFactory->method('getAdapter')
            ->with(AuthProvider::GOOGLE)
            ->willReturn($mockAdapter);

        return $mockFactory;
    }

    public function testSuccessfulGoogleCallbackForNewUser(): void
    {
        $mockFactory = $this->createMockFactory(new OAuthUserData(
            providerId: 'google_123456',
            email: 'newuser@example.com',
            provider: AuthProvider::GOOGLE
        ));

        $client = static::createClient();
        $client->getContainer()->set(OAuthAdapterFactory::class, $mockFactory);

        $response = $client->request('GET', '/api/connect/google', [
            'query' => [
                'code' => 'valid_auth_code_123'
            ]
        ]);

        $this->assertResponseStatusCodeSame(200);

        $data = $response->toArray();
        $this->assertArrayHasKey('success', $data);
        $this->assertTrue($data['success']);
        $this->assertArrayHasKey('token', $data);
        $this->assertNotEmpty($data['token']);
        $this->assertIsString($data['token']);
        $this->assertArrayHasKey('token_type', $data);
        $this->assertEquals('bearer', $data['token_type']);


        $user = $this->em->getRepository(User::class)->findOneBy([
            'userIdentity.provider' => AuthProvider::GOOGLE->value,
            'userIdentity.userId' => 'google_123456'
        ]);

        $this->assertNotNull($user);
        $this->assertEquals('newuser@example.com', $user->getEmail());
    }

    public function testSuccessfulGoogleCallbackForExistingUser(): void
    {
        $userIdentity = new UserIdentity(AuthProvider::GOOGLE, 'google_existing_123');
        $existingUser = new User(
            $userIdentity,
            'existinguser@example.com',
        );
        $this->em->persist($existingUser);
        $this->em->flush();

        $mockFactory = $this->createMockFactory(new OAuthUserData(
            providerId: 'google_existing_123',
            email: 'existinguser@example.com',
            provider: AuthProvider::GOOGLE
        ));

        $client = static::createClient();
        $client->getContainer()->set(OAuthAdapterFactory::class, $mockFactory);
        $response = $client->request('GET', '/api/connect/google', [
            'query' => [
                'code' => 'valid_auth_code_456'
            ]
        ]);

        $this->assertResponseStatusCodeSame(200);

        $data = $response->toArray();
        $this->assertTrue($data['success']);
        $this->assertNotEmpty($data['token']);

        $users = $this->em->getRepository(User::class)->findBy([
            'userIdentity.provider' => AuthProvider::GOOGLE->value,
            'userIdentity.userId' => 'google_existing_123'
        ]);

        $this->assertCount(1, $users);
    }

    public function testGoogleCallbackReturnsBadRequestWhenCodeIsMissing(): void
    {
        $client = static::createClient();
        $response = $client->request('GET', '/api/connect/google', [
            'query' => []
        ]);

        $this->assertResponseStatusCodeSame(400);

        $data = $response->toArray(false);
        $this->assertArrayHasKey('success', $data);
        $this->assertFalse($data['success']);
        $this->assertArrayHasKey('error', $data);
        $this->assertStringContainsString('The request does not contain an authorization code', $data['error']);
    }

    public function testGoogleCallbackReturnsInternalServerError(): void
    {
        $mockAdapter = $this->createMock(OAuthAdapterInterface::class);
        $mockAdapter->method('getUserData')
            ->willThrowException(new \Exception());
        $mockAdapter->method('getProviderName')
            ->willReturn(AuthProvider::GOOGLE);

        $mockFactory = $this->createMock(OAuthAdapterFactory::class);
        $mockFactory->method('getAdapter')
            ->with(AuthProvider::GOOGLE)
            ->willReturn($mockAdapter);

        $client = static::createClient();
        $client->getContainer()->set(OAuthAdapterFactory::class, $mockFactory);
        $response = $client->request('GET', '/api/connect/google', [
            'query' => [
                'code' => 'invalid_code'
            ]
        ]);

        $this->assertResponseStatusCodeSame(500);

        $data = $response->toArray(false);

        $this->assertFalse($data['success']);
        $this->assertArrayHasKey('error', $data);
        $this->assertEquals('Internal authentication error', $data['error']);
    }
}
