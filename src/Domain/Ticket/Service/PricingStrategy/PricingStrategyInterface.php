<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service\PricingStrategy;

use App\Domain\Ticket\ValueObject\TicketPrice;

interface PricingStrategyInterface
{
    public function calculatePrice(PricingContext $context): TicketPrice;
}
