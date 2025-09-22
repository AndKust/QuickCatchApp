<?php

declare(strict_types=1);

namespace App\Application\User\Query;

use App\Domain\User\Enum\AuthProvider;

readonly class GetUserDataFromProviderQuery
{
    public function __construct(
        public AuthProvider $provider,
        public string $authCode
    ) {}
}
