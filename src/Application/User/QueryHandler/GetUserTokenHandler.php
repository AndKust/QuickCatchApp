<?php

declare(strict_types=1);

namespace App\Application\User\QueryHandler;

use App\Application\User\Query\GetUserTokenQuery;
use App\Domain\User\Exception\UnsupportedOAuthProviderException;
use App\Domain\User\Service\OAuth\GetUserTokenService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class GetUserTokenHandler
{
    public function __construct(
        private GetUserTokenService $service

    ) {
    }

    /**
     * @throws UnsupportedOAuthProviderException
     */
    public function __invoke(GetUserTokenQuery $query): string
    {
        return $this->service->getToken($query->authCode);
    }
}
