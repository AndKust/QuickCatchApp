<?php

declare(strict_types=1);

namespace App\Application\User\Command;

use App\Domain\User\ValueObject\OAuthUserData;
use App\Domain\User\ValueObject\UserIdentity;

readonly class CreateUserCommand
{
    public function __construct(
        public UserIdentity $userIdentity,
        public OAuthUserData $userData,
    ) {}
}
