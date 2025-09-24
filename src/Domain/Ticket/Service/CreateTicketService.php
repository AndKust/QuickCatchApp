<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service;

use App\Domain\Event\Exception\EventNotFoundException;
use App\Domain\Event\Repository\EventRepositoryInterface;
use App\Domain\Ticket\Entity\Ticket;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\ValueObject\TicketPrice;
use App\Domain\User\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

readonly class CreateTicketService
{
    public function __construct(
        private EventRepositoryInterface $eventRepository,
        private EntityManagerInterface $entityManager
    )
    {
    }

    /**
     * @throws EventNotFoundException
     */
    public function createTicket(User $user, string $eventUuid, TicketType $ticketType): Ticket
    {
        $event = $this->eventRepository->findOneByUuid($eventUuid);
        if (!$event) {
            throw new EventNotFoundException();
        };

        $ticket = new Ticket(
            event: $event,
            type: $ticketType,
            ticketPrice: TicketPrice::calculate($event->getBasicPrice()),
            user: $user
        );

        $this->entityManager->persist($ticket);
        $this->entityManager->flush();

        return $ticket;
    }
}
