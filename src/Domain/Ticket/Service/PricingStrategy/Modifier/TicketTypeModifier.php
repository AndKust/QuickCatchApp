<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service\PricingStrategy\Modifier;

use App\Domain\Ticket\Service\PricingStrategy\PriceModifierInterface;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\ValueObject\TicketPrice;

class TicketTypeModifier implements PriceModifierInterface
{
    public static function modify(PricingContext $context, ?TicketPrice $calculatedPrice = null): TicketPrice
    {
        $multiplier = $context->getTicketType()->basicPriceMultiplier();
        $ticketPrice = $calculatedPrice ?? TicketPrice::create(
            $context->getEventBasicPrice()->getAmount(),
            $context->getEventBasicPrice()->getCurrency()
        );

        return TicketPrice::multiply($ticketPrice, $multiplier);
    }
}
