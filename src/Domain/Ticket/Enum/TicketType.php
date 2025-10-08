<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Enum;

enum TicketType: string
{
    case NORMAL = 'normal';
    case PREMIUM = 'premium';
    case VIP = 'vip';
    case DISCOUNTED_TICKET = 'discounted_ticket';

    public function basicPriceMultiplier(): float
    {
        return match($this) {
            self::NORMAL => 1.0,
            self::PREMIUM => 1.2,
            self::DISCOUNTED_TICKET => 0.8,
            self::VIP => 2.5
        };
    }
}
