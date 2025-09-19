<?php

declare(strict_types=1);

namespace App\Domain\User\Exception;

use App\Domain\User\Enum\AuthProvider;

final class UnsupportedOAuthProviderException extends \Exception
{
    public function __construct(AuthProvider $provider)
    {
        parent::__construct(
            "OAuth provider '{$provider->value}' is not supported"
        );
    }
}
