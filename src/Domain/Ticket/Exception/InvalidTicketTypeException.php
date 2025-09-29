<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Exception;

final class InvalidTicketTypeException extends \Exception
{
    public function __construct(string $ticketType)
    {
        parent::__construct(
            sprintf("Ticket type equal to = '%s' is not supported", $ticketType)
        );
    }
}
