<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ticket\Service;

use App\Domain\Event\Entity\Event;
use App\Domain\Event\Repository\EventRepositoryInterface;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\PricingStrategy\PricingStrategyInterface;
use App\Domain\Ticket\Service\TicketPriceCalculatorService;
use App\Domain\Ticket\ValueObject\TicketPrice;
use PHPUnit\Framework\TestCase;

class TicketPriceCalculatorServiceTest extends TestCase
{
    private EventRepositoryInterface $eventRepository;
    private TicketPriceCalculatorService $ticketPriceCalculatorService;
    private PricingStrategyInterface $pricingStrategy;

    protected function setUp(): void
    {
        $this->eventRepository = $this->createMock(EventRepositoryInterface::class);
        $this->ticketPriceCalculatorService = new TicketPriceCalculatorService($this->eventRepository);
        $this->pricingStrategy = $this->createMock(PricingStrategyInterface::class);
    }

    public function testCalculatePricesForEventReturnsArrayOfPricesForAllTicketTypes(): void
    {
        $eventUuid = '1e1e6860-cdb6-4d73-bd27-0f9307895cc4';
        $basicPrice = new EventBasicPrice(10000, 'PLN');

        $event = $this->createMock(Event::class);

        $this->eventRepository
            ->expects($this->once())
            ->method('findOneByUuid')
            ->with($eventUuid)
            ->willReturn($event);

        $event->method('getBasicPrice')->willReturn($basicPrice);
        $event->method('getStartDate')->willReturn(new \DateTimeImmutable('2025-10-15'));
        $event->method('getCalculationStrategy')->willReturn($this->pricingStrategy);

        $prices = $this->ticketPriceCalculatorService->calculatePricesForEvent($eventUuid);

        $this->assertCount(count(TicketType::cases()), $prices);

        foreach (TicketType::cases() as $ticketType) {
            $this->assertArrayHasKey($ticketType->value, $prices);
            $this->assertInstanceOf(TicketPrice::class, $prices[$ticketType->value]);
        }
    }
}
