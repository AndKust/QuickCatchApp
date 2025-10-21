<?php

declare(strict_types=1);

namespace App\Domain\User\Service\OAuth;

use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\Exception\UnsupportedOAuthProviderException;
use App\Domain\User\ValueObject\OAuthUserData;
use App\Infrastructure\User\OAuth\OAuthAdapterFactory;

class GetUserDataFromProviderService
{
    public function __construct(
        private readonly OAuthAdapterFactory $adapterFactory
    ) {}

    /**
     * @throws UnsupportedOAuthProviderException
     */
    public function getData(AuthProvider $provider, string $authCode): OAuthUserData
    {
        $adapter = $this->adapterFactory->getAdapter($provider);
        return $adapter->getUserData($authCode);
    }
}
