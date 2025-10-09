<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Domain\Event\Entity\Event;
use App\Domain\Event\Enum\EventStatus;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Event\ValueObject\EventLocation;
use App\Domain\Ticket\Enum\PricingStrategyType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EventTest extends TestCase
{
    private EventLocation $location;

    protected function setUp(): void
    {
        $this->location = new EventLocation(
            'ul. Przykładowa 123',
            'Warszawa',
            '00-001',
            'Polska'
        );
    }

    public function testEventCreation(): void
    {
        $startDate = new \DateTimeImmutable('2024-12-01 18:00:00');
        $endDate = new \DateTimeImmutable('2024-12-01 22:00:00');

        $event = new Event(
            'Test Event',
            $startDate,
            $endDate,
            $this->location,
            EventStatus::NEW,
            'Test description',
            new EventBasicPrice(25000, 'EUR'),
            PricingStrategyType::FIXED_PRICE
        );

        $this->assertSame('Test Event', $event->getTitle());
        $this->assertEquals($startDate, $event->getStartDate());
        $this->assertInstanceOf(\DateTimeImmutable::class, $event->getStartDate());
        $this->assertEquals($endDate, $event->getEndDate());
        $this->assertInstanceOf(\DateTimeImmutable::class, $event->getEndDate());
        $this->assertSame($this->location, $event->getLocation());
        $this->assertSame(EventStatus::NEW, $event->getStatus());
        $this->assertSame('Test description', $event->getDescription());
        $this->assertSame(25000, $event->getBasicPrice()->getAmount());
        $this->assertSame('EUR', $event->getBasicPrice()->getCurrency());
    }

    public function testEventCreationWithNullDescription(): void
    {
        $startDate = new \DateTimeImmutable('2024-12-01 18:00:00');
        $endDate = new \DateTimeImmutable('2024-12-01 22:00:00');

        $event = new Event(
            'Test Event',
            $startDate,
            $endDate,
            $this->location,
            EventStatus::NEW,
            null,
            new EventBasicPrice(30000, 'EUR'),
            PricingStrategyType::FIXED_PRICE
        );

        $this->assertNull($event->getDescription());
    }

    #[DataProvider('eventStatuses')]
    public function testGetStatusWithDifferentValues(EventStatus $status): void
    {
        $event = new Event(
            'Test Event Title',
            new \DateTimeImmutable('2024-12-01 18:00:00'),
            new \DateTimeImmutable('2024-12-01 22:00:00'),
            $this->location,
            $status,
            'Test description',
            new EventBasicPrice(50000, 'EUR'),
            PricingStrategyType::FIXED_PRICE
        );

        $this->assertSame($status, $event->getStatus());
    }

    public static function eventStatuses(): \Generator
    {
        foreach (EventStatus::cases() as $status) {
            yield [$status];
        }
    }
}
