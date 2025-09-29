<?php

declare(strict_types=1);

namespace App\Domain\User\Repository;

use App\Domain\User\Entity\User;
use App\Domain\User\ValueObject\UserIdentity;

interface UserRepositoryInterface
{
    public function findOneById(int $id): ?User;
    public function findByIdentity(UserIdentity $identity): ?User;
    public function findGoogleUsers(): array;
}
