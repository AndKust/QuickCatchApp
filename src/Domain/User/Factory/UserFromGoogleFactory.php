<?php

declare(strict_types=1);

namespace App\Domain\User\Factory;

use App\Domain\User\Entity\User;
use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\ValueObject\UserIdentity;

final readonly class UserFromGoogleFactory implements UserFactoryStrategyInterface
{
    public function createUser(UserIdentity $userIdentity, string $email, string $firstName): User
    {
        return new User($userIdentity, $email, $firstName, 'LastNameExample');
    }

    public function supports(AuthProvider $provider): bool
    {
        return $provider->value == AuthProvider::GOOGLE;
    }
}
