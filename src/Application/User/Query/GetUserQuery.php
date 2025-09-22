<?php

declare(strict_types=1);

namespace App\Application\User\Query;

use App\Domain\User\ValueObject\OAuthUserData;

readonly class GetUserQuery
{
    public function __construct(
        public OAuthUserData $userData,
    ) {}
}
