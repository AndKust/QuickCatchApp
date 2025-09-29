<?php

declare(strict_types=1);

namespace App\Domain\Event\Repository;

use App\Domain\Event\Entity\Event;

interface EventRepositoryInterface
{
    public function findOneByUuid(string $uuid): Event|null;
}
