<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service\PricingStrategy;

use App\Domain\Ticket\ValueObject\TicketPrice;

interface PriceModifierInterface
{
    public static function modify(PricingContext $context, ?TicketPrice $calculatedPrice = null ): TicketPrice;
}
