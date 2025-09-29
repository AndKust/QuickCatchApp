<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\Exception\InvalidOAuthUserDataException;
use App\Domain\User\ValueObject\OAuthUserData;
use PHPUnit\Framework\TestCase;

class OAuthUserDataTest extends TestCase
{
    public function testValidOAuthUserDataCreation(): void
    {
        $userData = new OAuthUserData(
            providerId: '123456789',
            email: 'test@example.com',
            firstName: 'John',
            lastName: 'Doe',
            provider: AuthProvider::GOOGLE
        );

        $this->assertEquals('123456789', $userData->providerId);
        $this->assertEquals('test@example.com', $userData->email);
        $this->assertEquals('John', $userData->firstName);
        $this->assertEquals('Doe', $userData->lastName);
        $this->assertEquals(AuthProvider::GOOGLE, $userData->provider);
    }

    public function testThrowsExceptionForEmptyProviderId(): void
    {
        $this->expectException(InvalidOAuthUserDataException::class);

        new OAuthUserData(
            providerId: '',
            email: 'test@example.com',
            firstName: 'John',
            lastName: 'Doe',
            provider: AuthProvider::GOOGLE
        );
    }

    public function testThrowsExceptionForEmptyEmail(): void
    {
        $this->expectException(InvalidOAuthUserDataException::class);

        new OAuthUserData(
            providerId: '123456789',
            email: '',
            firstName: 'John',
            lastName: 'Doe',
            provider: AuthProvider::GOOGLE
        );
    }

    public function testThrowsExceptionForInvalidEmailFormat(): void
    {
        $this->expectException(InvalidOAuthUserDataException::class);

        new OAuthUserData(
            providerId: '123456789',
            email: 'invalid-email',
            firstName: 'John',
            lastName: 'Doe',
            provider: AuthProvider::GOOGLE
        );
    }

    public function testThrowsExceptionForEmptyFirstName(): void
    {
        $this->expectException(InvalidOAuthUserDataException::class);

        new OAuthUserData(
            providerId: '123456789',
            email: 'test@example.com',
            firstName: '',
            lastName: 'Doe',
            provider: AuthProvider::GOOGLE
        );
    }

    public function testAllowsEmptyLastName(): void
    {
        $userData = new OAuthUserData(
            providerId: '123456789',
            email: 'test@example.com',
            firstName: 'John',
            lastName: '',
            provider: AuthProvider::GOOGLE
        );

        $this->assertEquals('', $userData->lastName);
    }
}
