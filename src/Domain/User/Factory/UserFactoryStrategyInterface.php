<?php

declare(strict_types=1);

namespace App\Domain\User\Factory;

use App\Domain\User\Entity\User;
use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\ValueObject\UserIdentity;

interface UserFactoryStrategyInterface
{
    public function createUser(UserIdentity $userIdentity, string $email, string $firstName): User;
    public function supports(AuthProvider $provider): bool;
}
