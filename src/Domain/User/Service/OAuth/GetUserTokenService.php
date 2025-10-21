<?php

declare(strict_types=1);

namespace App\Domain\User\Service\OAuth;

use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\Exception\UnsupportedOAuthProviderException;
use App\Domain\User\ValueObject\UserIdentity;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;

class GetUserTokenService
{
    public function __construct(
        private readonly GetUserDataFromProviderService $getUserDataFromProviderService,
        private readonly GetUserService  $getUserService,
        private readonly CreateUserService $createUserService,
        private readonly JWTTokenManagerInterface $jwtManager
    )
    {
    }

    /**
     * @throws UnsupportedOAuthProviderException
     */
    public function getToken(string $authCode): string
    {
        $userData = $this->getUserDataFromProviderService->getData(AuthProvider::GOOGLE, $authCode);
        $user = $this->getUserService->getUser($userData->provider, $userData->providerId) ??
            $this->createUserService->createNewUser(UserIdentity::fromGoogle($userData->providerId), $userData);

        if (!$user) {
            $user = $this->getUserService->getUser($userData->provider, $userData->providerId);
        }

        return $this->jwtManager->create($user);
    }
}
