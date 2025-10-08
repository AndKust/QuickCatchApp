<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service\PricingStrategy;

use App\Domain\Ticket\Service\PricingStrategy\Modifier\EventTimeProximityModifier;
use App\Domain\Ticket\Service\PricingStrategy\Modifier\TicketTypeModifier;
use App\Domain\Ticket\ValueObject\TicketPrice;

final readonly class TicketPricingRisingPriceStrategy implements PricingStrategyInterface
{
    public function calculatePrice(PricingContext $context): TicketPrice
    {
        $timeBasedPrice = EventTimeProximityModifier::modify($context);

        return TicketTypeModifier::modify($context, $timeBasedPrice);
    }
}
