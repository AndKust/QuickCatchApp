<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Domain\Event\Entity\Event;
use App\Domain\Event\Entity\EventLocation;
use App\Domain\Event\Enum\EventStatus;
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
            'Test description'
        );

        $this->assertSame('Test Event', $event->getTitle());
        $this->assertEquals($startDate, $event->getStartDate());
        $this->assertEquals($endDate, $event->getEndDate());
        $this->assertSame($this->location, $event->getLocation());
        $this->assertSame(EventStatus::NEW, $event->getStatus());
        $this->assertSame('Test description', $event->getDescription());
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
            null
        );

        $this->assertNull($event->getDescription());
    }

    public function testGetTitle(): void
    {
        $event = $this->createTestEvent();
        
        $this->assertSame('Test Event Title', $event->getTitle());
        $this->assertIsString($event->getTitle());
    }

    public function testGetStartDate(): void
    {
        $startDate = new \DateTimeImmutable('2024-12-01 18:00:00');
        $event = $this->createTestEventWithDates($startDate, new \DateTimeImmutable('2024-12-01 22:00:00'));
        
        $this->assertEquals($startDate, $event->getStartDate());
        $this->assertInstanceOf(\DateTimeImmutable::class, $event->getStartDate());
    }

    public function testGetEndDate(): void
    {
        $endDate = new \DateTimeImmutable('2024-12-01 22:00:00');
        $event = $this->createTestEventWithDates(new \DateTimeImmutable('2024-12-01 18:00:00'), $endDate);
        
        $this->assertEquals($endDate, $event->getEndDate());
        $this->assertInstanceOf(\DateTimeImmutable::class, $event->getEndDate());
    }

    public function testGetLocation(): void
    {
        $event = $this->createTestEvent();
        
        $this->assertSame($this->location, $event->getLocation());
        $this->assertInstanceOf(EventLocation::class, $event->getLocation());
    }

    public function testGetStatus(): void
    {
        $event = $this->createTestEvent();
        
        $this->assertSame(EventStatus::NEW, $event->getStatus());
        $this->assertInstanceOf(EventStatus::class, $event->getStatus());
    }

    public function testGetStatusWithDifferentValues(): void
    {
        $statuses = [
            EventStatus::NEW,
            EventStatus::PLANNED,
            EventStatus::ACTIVE,
            EventStatus::FINISHED,
            EventStatus::CANCELLED
        ];

        foreach ($statuses as $status) {
            $event = $this->createTestEventWithStatus($status);
            $this->assertSame($status, $event->getStatus());
        }
    }

    public function testGetDescription(): void
    {
        $event = $this->createTestEvent();
        
        $this->assertSame('Test description', $event->getDescription());
        $this->assertIsString($event->getDescription());
    }

    public function testGetDescriptionWhenNull(): void
    {
        $event = $this->createTestEventWithDescription(null);
        
        $this->assertNull($event->getDescription());
    }

    private function createTestEvent(): Event
    {
        return new Event(
            'Test Event Title',
            new \DateTimeImmutable('2024-12-01 18:00:00'),
            new \DateTimeImmutable('2024-12-01 22:00:00'),
            $this->location,
            EventStatus::NEW,
            'Test description'
        );
    }

    private function createTestEventWithDates(\DateTimeImmutable $startDate, \DateTimeImmutable $endDate): Event
    {
        return new Event(
            'Test Event',
            $startDate,
            $endDate,
            $this->location,
            EventStatus::NEW,
            'Test description'
        );
    }

    private function createTestEventWithStatus(EventStatus $status): Event
    {
        return new Event(
            'Test Event',
            new \DateTimeImmutable('2024-12-01 18:00:00'),
            new \DateTimeImmutable('2024-12-01 22:00:00'),
            $this->location,
            $status,
            'Test description'
        );
    }

    private function createTestEventWithDescription(?string $description): Event
    {
        return new Event(
            'Test Event',
            new \DateTimeImmutable('2024-12-01 18:00:00'),
            new \DateTimeImmutable('2024-12-01 22:00:00'),
            $this->location,
            EventStatus::NEW,
            $description
        );
    }
}