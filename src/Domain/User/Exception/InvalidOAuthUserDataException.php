<?php

declare(strict_types=1);

namespace App\Domain\User\Exception;

use App\Domain\User\Enum\AuthProvider;

final class InvalidOAuthUserDataException extends \Exception
{
    public static function emptyProviderId(AuthProvider $provider): self
    {
        return new self("Provider ID cannot be empty for {$provider->value} authentication");
    }

    public static function emptyEmail(AuthProvider $provider): self
    {
        return new self("Email cannot be empty for {$provider->value} authentication");
    }

    public static function invalidEmail(string $email, AuthProvider $provider): self
    {
        return new self("Invalid email format '{$email}' for {$provider->value} authentication");
    }

    public static function emptyFirstName(AuthProvider $provider): self
    {
        return new self("First name cannot be empty for {$provider->value} authentication");
    }

//    public static function emptyLastName(AuthProvider $provider): self
//    {
//        return new self("Last name cannot be empty for {$provider->value} authentication");
//    }
}
