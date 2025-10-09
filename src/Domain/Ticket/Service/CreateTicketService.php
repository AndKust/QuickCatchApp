<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Service;

use App\Domain\Event\Exception\EventNotFoundException;
use App\Domain\Event\Repository\EventRepositoryInterface;
use App\Domain\Ticket\Entity\Ticket;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\ValueObject\TicketPrice;
use App\Domain\User\Repository\UserRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;

readonly class CreateTicketService
{
    public function __construct(
        private EventRepositoryInterface $eventRepository,
        private UserRepositoryInterface $userRepository,
        private EntityManagerInterface $entityManager
    )
    {
    }

    /**
     * @throws EventNotFoundException
     * @throws UserNotFoundException
     */
    public function createTicket(int $userId, string $eventUuid, TicketType $ticketType): Ticket
    {
        $user = $this->userRepository->findOneById($userId);
        if (!$user) {
            throw new UserNotFoundException();
        }

        $event = $this->eventRepository->findOneByUuid($eventUuid);
        if (!$event) {
            throw EventNotFoundException::withUuid($eventUuid);
        };

        $pricingContext = new PricingContext(
            $event->getBasicPrice(),
            $ticketType,
            $event->getStartDate(),
            new \DateTimeImmutable()
        );

        $ticket = new Ticket(
            event: $event,
            type: $ticketType,
            ticketPrice: TicketPrice::calculate($pricingContext, $event->getPricingStrategy()),
            user: $user
        );

        $this->entityManager->persist($ticket);
        $this->entityManager->flush();

        return $ticket;
    }
}
