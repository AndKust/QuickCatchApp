<?php

declare(strict_types=1);

namespace App\Domain\User\Service\OAuth;

use App\Domain\User\Entity\User;
use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\Repository\UserRepository;
use App\Domain\User\ValueObject\UserIdentity;

class GetUserService
{
    public function __construct(private readonly UserRepository $userRepository)
    {
    }

    public function getUser(AuthProvider $provider, string $providerId) : ?User
    {
        $identity = new UserIdentity($provider, $providerId);

        return $this->userRepository->findByIdentity($identity);
    }
}
