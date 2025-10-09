<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ticket\Entity;

use App\Domain\Event\Entity\Event;
use App\Domain\Event\Enum\EventStatus;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Event\ValueObject\EventLocation;
use App\Domain\Ticket\Entity\Ticket;
use App\Domain\Ticket\Enum\PricingStrategyType;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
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
    private PricingContext $pricingContext;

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
            new EventBasicPrice(30000, 'PLN'),
            PricingStrategyType::FIXED_PRICE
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

        $this->pricingContext = new PricingContext(
            $this->event->getBasicPrice(),
            TicketType::NORMAL,
            $this->event->getStartDate(),
            new \DateTimeImmutable()
        );
    }

    public function testTicketCreation(): void
    {

        $ticket = new Ticket(
            $this->event,
            TicketType::NORMAL,
            TicketPrice::calculate($this->pricingContext, $this->event->getCalculationStrategy()),
            $this->user
        );

        $this->assertSame($this->event, $ticket->getEvent());
        $this->assertSame(TicketType::NORMAL, $ticket->getType());
        $this->assertEquals($ticket->getTicketPrice()->getAmount(), $this->event->getBasicPrice()->getAmount());
        $this->assertEquals($ticket->getTicketPrice()->getCurrency(), $this->event->getBasicPrice()->getCurrency());
        $this->assertSame($this->user, $ticket->getUser());
    }

    #[DataProvider('ticketTypes')]
    public function testCreateTicketWithDifferentTypes(TicketType $ticketType): void
    {
        $pricingContext = new PricingContext(
            $this->event->getBasicPrice(),
            $ticketType,
            $this->event->getStartDate(),
            new \DateTimeImmutable()
        );

        $ticket = new Ticket(
            $this->event,
            $ticketType,
            TicketPrice::calculate($pricingContext, $this->event->getCalculationStrategy()),
            $this->user
        );

        $this->assertSame($ticketType, $ticket->getType());
    }

    public static function ticketTypes(): \Generator
    {
        foreach (TicketType::cases() as $type) {
            yield [$type];
        }
    }
}
