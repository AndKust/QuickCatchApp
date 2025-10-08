<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service\PricingStrategy;

use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Ticket\Enum\TicketType;

readonly class PricingContext
{
    public function __construct(
        private EventBasicPrice $eventBasicPrice,
        private TicketType $ticketType,
        private \DateTimeImmutable $eventDate,
        private \DateTimeImmutable $purchaseDate
    ) {}

    public function getEventBasicPrice(): EventBasicPrice
    {
        return $this->eventBasicPrice;
    }

    public function getTicketType(): TicketType
    {
        return $this->ticketType;
    }

    public function getDaysUntilEvent(): int
    {
        $diff = $this->eventDate->diff($this->purchaseDate);
        return $diff->days;
    }

    public function getEventDate(): \DateTimeImmutable
    {
        return $this->eventDate;
    }
}
