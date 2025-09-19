<?php

declare(strict_types=1);

namespace App\Application\User\QueryHandler;

use App\Application\User\Query\GetUserQuery;
use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepository;
use App\Domain\User\ValueObject\UserIdentity;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class GetUserHandler
{
    public function __construct(private UserRepository $userRepository)
    {
    }

    public function __invoke(GetUserQuery $query): ?User
    {
        $identity = new UserIdentity($query->userData->provider, $query->userData->providerId);

        return $this->userRepository->findByIdentity($identity);
    }
}