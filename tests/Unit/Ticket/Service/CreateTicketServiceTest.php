<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ticket\Service;

use App\Domain\Event\Entity\Event;
use App\Domain\Event\Exception\EventNotFoundException;
use App\Domain\Event\Repository\EventRepositoryInterface;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\CreateTicketService;
use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;

class CreateTicketServiceTest extends TestCase
{
    private EventRepositoryInterface $eventRepository;
    private UserRepositoryInterface $userRepository;
    private EntityManagerInterface $entityManager;
    private CreateTicketService $service;

    protected function setUp(): void
    {
        $this->eventRepository = $this->createMock(EventRepositoryInterface::class);
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->service = new CreateTicketService($this->eventRepository, $this->userRepository, $this->entityManager);
    }

    public function testCreateTicketSuccessfully(): void
    {
        $userId = 123;
        $user = $this->createMock(User::class);
        $eventUuid = '1e1e6860-cdb6-4d73-bd27-0f9307895cc4';
        $ticketType = TicketType::NORMAL;
        $event = $this->createMock(Event::class);

        $this->userRepository
            ->expects($this->once())
            ->method('findOneById')
            ->with($userId)
            ->willReturn($user);

        $this->eventRepository
            ->expects($this->once())
            ->method('findOneByUuid')
            ->with($eventUuid)
            ->willReturn($event);

        $event->expects($this->once())->method('getBasicPrice');
        $event->expects($this->once())->method('getStartDate');

        $event->expects($this->once())->method('getCalculationStrategy');
        $this->entityManager->expects($this->once())->method('persist');
        $this->entityManager->expects($this->once())->method('flush');

        $this->service->createTicket($userId, $eventUuid, $ticketType);
    }

    public function testCreateTicketThrowsUserNotFoundExceptionWhenEventNotExists(): void
    {
        $userId = 124;
        $eventUuid = 'f1d8a5a6-0436-4c75-8144-1de9c099ef0c';
        $ticketType = TicketType::NORMAL;

        $this->userRepository
            ->expects($this->once())
            ->method('findOneById')
            ->with($userId)
            ->willReturn(null);

        $this->expectException(UserNotFoundException::class);

        $this->service->createTicket($userId, $eventUuid, $ticketType);
    }

    public function testCreateTicketThrowsEventNotFoundExceptionWhenEventNotExists(): void
    {
        $userId = 124;
        $user = $this->createMock(User::class);
        $eventUuid = 'non-existing-event-uuid';
        $ticketType = TicketType::NORMAL;

        $this->userRepository
            ->expects($this->once())
            ->method('findOneById')
            ->with($userId)
            ->willReturn($user);

        $this->eventRepository
            ->expects($this->once())
            ->method('findOneByUuid')
            ->with($eventUuid)
            ->willReturn(null);

        $this->expectException(EventNotFoundException::class);

        $this->service->createTicket($userId, $eventUuid, $ticketType);
    }
}
