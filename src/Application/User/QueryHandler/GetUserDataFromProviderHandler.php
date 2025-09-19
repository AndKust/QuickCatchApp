<?php

declare(strict_types=1);

namespace App\Application\User\QueryHandler;

use App\Application\User\Query\GetUserDataFromProviderQuery;
use App\Domain\User\Exception\UnsupportedOAuthProviderException;
use App\Domain\User\ValueObject\OAuthUserData;
use App\Infrastructure\User\OAuth\OAuthAdapterFactory;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class GetUserDataFromProviderHandler
{
    public function __construct(
        private OAuthAdapterFactory $adapterFactory
    ) {}

    /**
     * @throws UnsupportedOAuthProviderException
     */
    public function __invoke(GetUserDataFromProviderQuery $query): OAuthUserData
    {
        $adapter = $this->adapterFactory->getAdapter($query->provider);
        return $adapter->getUserData($query->authCode);
    }
}
