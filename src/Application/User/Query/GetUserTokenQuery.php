<?php

declare(strict_types=1);

namespace App\Application\User\Query;

readonly class GetUserTokenQuery
{
    public function __construct(
        public string $authCode
    ) {}
}
