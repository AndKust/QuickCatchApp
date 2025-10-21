<?php

declare(strict_types=1);

namespace App\Application\User\QueryHandler;

use App\Application\User\Query\GetGoogleAuthUrlQuery;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class GetGoogleAuthUrlHandler
{
    public function __construct(
        private ClientRegistry $clientRegistry

    ) {
    }

    public function __invoke(GetGoogleAuthUrlQuery $query)
    {
        $googleClient = $this->clientRegistry->getClient('google');

        return $googleClient->getOAuth2Provider()->getAuthorizationUrl([
            'scope' => ['openid', 'profile', 'email']
        ]);
    }
}
