<?php

declare(strict_types=1);

namespace App\Application\Ticket\Command;

use App\Domain\Ticket\Enum\TicketType;
use App\Domain\User\Entity\User;

readonly class CreateTicketCommand
{
    public function __construct(
        public User $user,
        public string $eventUuid,
        public TicketType $ticketType,
    ) {}
}
