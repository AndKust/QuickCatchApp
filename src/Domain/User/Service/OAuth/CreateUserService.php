<?php

declare(strict_types=1);

namespace App\Domain\User\Service\OAuth;

use App\Domain\User\Entity\User;
use App\Domain\User\Factory\UserFactoryStrategyProvider;
use App\Domain\User\ValueObject\OAuthUserData;
use App\Domain\User\ValueObject\UserIdentity;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

readonly class CreateUserService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger,
        private UserFactoryStrategyProvider $strategyProvider,
    ) {
    }

    public function createNewUser(UserIdentity $userIdentity, OAuthUserData $userData): User
    {
        $strategy = $this->strategyProvider->getStrategy($userData->provider);
        $user = $strategy->createUser($userIdentity, $userData->email, $userData->firstName);

        $this->entityManager->persist($user);

        $this->logger->info('New user created', [
            'provider' => $userData->provider->getDisplayName(),
            'user_id' => $userIdentity->getUserId(),
            'email' => $userData->email,
        ]);

        $this->entityManager->flush();

        return $user;
    }
}
