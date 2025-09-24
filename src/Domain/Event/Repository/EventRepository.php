<?php

namespace App\Domain\Event\Repository;

use App\Domain\Event\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EventRepository extends ServiceEntityRepository implements EventRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function findOneByUuid(string $uuid): Event|null
    {
        return $this->findOneBy(['uuid' => $uuid]);
    }
}
