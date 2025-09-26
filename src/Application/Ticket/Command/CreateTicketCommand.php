<?php

declare(strict_types=1);

namespace App\Application\Ticket\Command;

use App\Domain\Ticket\Enum\TicketType;

readonly class CreateTicketCommand
{
    public function __construct(
        public int $userId,
        public string $eventUuid,
        public TicketType $ticketType,
    ) {}
}
