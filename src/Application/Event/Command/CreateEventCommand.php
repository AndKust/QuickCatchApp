<?php

declare(strict_types=1);

namespace App\Application\Event\Command;

use App\Domain\Event\Enum\EventStatus;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Event\ValueObject\EventLocation;
use App\Domain\Ticket\Enum\PricingStrategyType;

readonly class CreateEventCommand
{
    public function __construct(
        public string $title,
        public \DateTimeImmutable $startDate,
        public \DateTimeImmutable $endDate,
        public EventLocation $eventLocation,
        public EventStatus $eventStatus,
        public string $description,
        public EventBasicPrice $eventBasicPrice,
        public PricingStrategyType $pricingStrategyType,
    )
    {
    }
}
