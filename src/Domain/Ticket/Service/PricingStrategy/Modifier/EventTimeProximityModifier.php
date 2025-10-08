<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service\PricingStrategy\Modifier;

use App\Domain\Ticket\Service\PricingStrategy\PriceModifierInterface;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\ValueObject\TicketPrice;

final class EventTimeProximityModifier implements PriceModifierInterface
{
    public static function modify(PricingContext $context, ?TicketPrice $calculatedPrice = null): TicketPrice
    {
        $daysUntilEvent = $context->getDaysUntilEvent();

        $multiplier = match(true) {
            $daysUntilEvent <= 7 => 1.5,
            $daysUntilEvent <= 30 => 1.3,
            default => 1.0
        };

        $ticketPrice = $calculatedPrice ?? TicketPrice::create(
            $context->getEventBasicPrice()->getAmount(),
            $context->getEventBasicPrice()->getCurrency()
        );

        return TicketPrice::multiply($ticketPrice, $multiplier);
    }
}
