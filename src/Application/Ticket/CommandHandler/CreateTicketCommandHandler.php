<?php

declare(strict_types=1);

namespace App\Application\Ticket\CommandHandler;

use App\Application\Ticket\Command\CreateTicketCommand;
use App\Domain\Event\Exception\EventNotFoundException;
use App\Domain\Ticket\Service\CreateTicketService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class CreateTicketCommandHandler
{
    public function __construct(private CreateTicketService $createTicketService)
    {
    }

    /**
     * @throws EventNotFoundException
     */
    public function __invoke(CreateTicketCommand $command): void
    {
        $this->createTicketService->createTicket($command->userId, $command->eventUuid, $command->ticketType);
        // add event for sending notification for user about new ticket
    }
}
