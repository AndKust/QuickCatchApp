<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service\PricingStrategy;

use App\Domain\Ticket\Service\PricingStrategy\Modifier\TicketTypeModifier;
use App\Domain\Ticket\ValueObject\TicketPrice;

final readonly class TicketPricingFixedPriceStrategy implements PricingStrategyInterface
{
    public function calculatePrice(PricingContext $context): TicketPrice
    {
        return TicketTypeModifier::modify($context);
    }
}
