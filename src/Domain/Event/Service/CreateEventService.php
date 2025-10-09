<?php

declare(strict_types=1);

namespace App\Domain\Event\Service;

use App\Domain\Event\Entity\Event;
use App\Domain\Event\Enum\EventStatus;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Event\ValueObject\EventLocation;
use App\Domain\Ticket\Enum\PricingStrategyType;
use Doctrine\ORM\EntityManagerInterface;

class CreateEventService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager
    )
    {
    }
    public function createEvent(
        string $title,
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDate,
        EventLocation $location,
        EventStatus $status,
        ?string $description,
        EventBasicPrice $basicPrice,
        PricingStrategyType $pricingStrategyType
    ): void
    {
        $event = new Event(
            $title,
            $startDate,
            $endDate,
            $location,
            $status,
            $description,
            $basicPrice,
            $pricingStrategyType
        );

        $this->entityManager->persist($event);
        $this->entityManager->flush();
    }
}
