<?php

declare(strict_types=1);

namespace App\Domain\User\Repository;

use App\Domain\User\Entity\User;
use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\ValueObject\UserIdentity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

class UserRepository extends ServiceEntityRepository implements UserRepositoryInterface
{
    public function findOneById(int $id): ?User
    {
        return $this->findOneBy(['id' => $id]);
    }

    public function findByIdentity(UserIdentity $identity): ?User
    {
        return $this->findOneBy([
            'userIdentity.provider' => $identity->getProvider(),
            'userIdentity.userId' => $identity->getUserId(),
        ]);
    }

    public function findGoogleUsers(): array
    {
        return $this->findBy(['userIdentity.provider' => AuthProvider::GOOGLE]);
    }
}
