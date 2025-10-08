<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service;

use App\Domain\Event\Repository\EventRepositoryInterface;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\ValueObject\TicketPrice;

readonly class TicketPriceCalculatorService
{
    public function __construct(
        private EventRepositoryInterface $eventRepository
    ) {}

    public function calculatePricesForEvent(string $eventUuid): array
    {
        $event = $this->eventRepository->findOneByUuid($eventUuid);

        $prices = [];
        foreach (TicketType::cases() as $ticketType) {
            $context = new PricingContext($event->getBasicPrice(), $ticketType, $event->getStartDate(), new \DateTimeImmutable());
            $prices[$ticketType->value] = TicketPrice::calculate($context, $event->getCalculationStrategy());
        }

        return $prices;
    }
}
