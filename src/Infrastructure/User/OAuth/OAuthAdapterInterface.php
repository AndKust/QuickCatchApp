<?php

declare(strict_types=1);

namespace App\Infrastructure\User\OAuth;

use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\ValueObject\OAuthUserData;

interface OAuthAdapterInterface
{
    public function getUserData(string $authCode): OAuthUserData;
    public function getProviderName(): AuthProvider;
}