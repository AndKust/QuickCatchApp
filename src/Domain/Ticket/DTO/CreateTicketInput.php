<?php

declare(strict_types=1);

namespace App\Domain\Ticket\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreateTicketInput
{
    #[Assert\Uuid]
    public string $eventUuid;

    #[Assert\NotBlank]
    public string $ticketType;
}
