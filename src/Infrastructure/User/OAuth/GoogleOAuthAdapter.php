<?php

declare(strict_types=1);

namespace App\Infrastructure\User\OAuth;

use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\Exception\InvalidOAuthUserDataException;
use App\Domain\User\ValueObject\OAuthUserData;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;

readonly class GoogleOAuthAdapter implements OAuthAdapterInterface
{
    public function __construct(
        private ClientRegistry $clientRegistry
    ) {}

    /**
     * @throws InvalidOAuthUserDataException
     */
    public function getUserData(string $authCode): OAuthUserData
    {
        $client = $this->clientRegistry->getClient('google');
        $googleUser = $client->fetchUser();

        return new OAuthUserData(
            providerId: $googleUser->getId(),
            email: $googleUser->getEmail(),
            firstName: $googleUser->getFirstName(),
            lastName: $googleUser->getLastName() ?? '',
            provider: AuthProvider::GOOGLE
        );
    }

    public function getProviderName(): AuthProvider
    {
        return AuthProvider::GOOGLE;
    }
}
