<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Enum;

use App\Domain\Ticket\Service\PricingStrategy\PricingStrategyInterface;
use App\Domain\Ticket\Service\PricingStrategy\TicketPricingFixedPriceStrategy;
use App\Domain\Ticket\Service\PricingStrategy\TicketPricingRisingPriceStrategy;

enum PricingStrategyType: string
{
    case FIXED_PRICE = 'fixed_price';
    case RISING_PRICE = 'rising_price';

    public function getStrategy(): PricingStrategyInterface
    {
        return match ($this) {
            self::FIXED_PRICE => new TicketPricingFixedPriceStrategy(),
            self::RISING_PRICE => new TicketPricingRisingPriceStrategy(),
        };
    }
}
