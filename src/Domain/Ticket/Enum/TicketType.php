<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Enum;

enum TicketType: string
{
    case NORMAL = 'normal';
    case DISCOUNTED_TICKET = 'discounted_ticket';
    case VIP = 'vip';
    case OTHER = 'other';
}
