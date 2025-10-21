<?php

declare(strict_types=1);

namespace App\Domain\User\Factory;

use App\Domain\User\Entity\User;
use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\ValueObject\UserIdentity;

final readonly class UserFromGoogleFactory implements UserFactoryStrategyInterface
{
    public function createUser(UserIdentity $userIdentity, string $email): User
    {
        return new User($userIdentity, $email);
    }

    public function supports(AuthProvider $provider): bool
    {
        return $provider->value == AuthProvider::GOOGLE;
    }
}
