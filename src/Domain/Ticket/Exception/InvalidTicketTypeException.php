<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Exception;

final class InvalidTicketTypeException extends \DomainException
{
    public static function invalidTicketType(string $ticketType): self
    {
        return new self(sprintf("Ticket type equal to = '%s' is not supported", $ticketType));
    }
}
