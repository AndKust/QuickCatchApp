<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ticket\Entity;

use App\Domain\Event\Entity\Event;
use App\Domain\Event\Entity\EventLocation;
use App\Domain\Event\Enum\EventStatus;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Ticket\Entity\Ticket;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\ValueObject\TicketPrice;
use App\Domain\User\Entity\User;
use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\ValueObject\UserIdentity;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TicketTest extends TestCase
{
    private Event $event;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $location = new EventLocation(
            'ul. Testowa 456',
            'Kraków',
            '30-001',
            'Polska'
        );

        $this->event = new Event(
            'Test Event for Tickets',
            new \DateTimeImmutable('2024-12-15 19:00:00'),
            new \DateTimeImmutable('2024-12-15 23:00:00'),
            $location,
            EventStatus::PLANNED,
            'Event description for ticket tests',
            new EventBasicPrice(30000, 'PLN')
        );

        $userIdentity = new UserIdentity(
            AuthProvider::GOOGLE,
            'anthony_polanski'
        );

        $this->user = new User(
            $userIdentity,
            'anthony_polanski@example.com',
            'Anthony',
            'Polanski'
        );
    }

    public function testTicketCreation(): void
    {
        $ticket = new Ticket(
            $this->event,
            TicketType::NORMAL,
            TicketPrice::calculate($this->event->getBasicPrice()),
            $this->user
        );

        $this->assertSame($this->event, $ticket->getEvent());
        $this->assertSame(TicketType::NORMAL, $ticket->getType());
        $this->assertEquals($ticket->getTicketPrice()->getAmount(), $this->event->getBasicPrice()->getAmount());
        $this->assertEquals($ticket->getTicketPrice()->getCurrency(), $this->event->getBasicPrice()->getCurrency());
        $this->assertSame($this->user, $ticket->getUser());
    }

    public function testTwoTicketPricesComparison(): void
    {
        $ticket = new Ticket(
            $this->event,
            TicketType::VIP,
            TicketPrice::calculate($this->event->getBasicPrice()),
            $this->user
        );

        $eventBasicPriceForComparison = new EventBasicPrice(30000, 'PLN');
        $this->assertTrue($ticket->getTicketPrice()->isEqual(TicketPrice::calculate($eventBasicPriceForComparison)));
    }

    #[DataProvider('ticketTypes')]
    public function testCreateTicketWithDifferentTypes(TicketType $type): void
    {
        $ticket = new Ticket(
            $this->event,
            $type,
            TicketPrice::calculate($this->event->getBasicPrice()),
            $this->user
        );

        $this->assertSame($type, $ticket->getType());
    }

    public function testGetEvent(): void
    {
        $ticket = new Ticket(
            $this->event,
            TicketType::VIP,
            TicketPrice::calculate($this->event->getBasicPrice()),
            $this->user
        );

        $retrievedEvent = $ticket->getEvent();

        $this->assertSame($this->event, $retrievedEvent);
        $this->assertSame('Test Event for Tickets', $retrievedEvent->getTitle());
        $this->assertSame(EventStatus::PLANNED, $retrievedEvent->getStatus());
    }

    public function testGetUser(): void
    {
        $ticket = new Ticket(
            $this->event,
            TicketType::DISCOUNTED_TICKET,
            TicketPrice::calculate($this->event->getBasicPrice()),
            $this->user
        );

        $retrievedUser = $ticket->getUser();

        $this->assertSame($this->user, $retrievedUser);
        $this->assertSame('anthony_polanski@example.com', $retrievedUser->getEmail());
    }

    public static function ticketTypes(): \Generator
    {
        foreach (TicketType::cases() as $type) {
            yield [$type];
        }
    }
}
