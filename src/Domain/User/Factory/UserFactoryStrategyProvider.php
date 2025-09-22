<?php

declare(strict_types=1);

namespace App\Domain\User\Factory;

use App\Domain\User\Enum\AuthProvider;

class UserFactoryStrategyProvider
{
    public function getStrategy(AuthProvider $provider): UserFactoryStrategyInterface
    {
        return match ($provider)
        {
            AuthProvider::GOOGLE => new UserFromGoogleFactory()
        };
    }
}
