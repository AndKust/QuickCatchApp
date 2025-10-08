<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ticket\Service\PricingStrategy\Modifier;

use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\PricingStrategy\Modifier\EventTimeProximityModifier;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\ValueObject\TicketPrice;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EventTimeProximityModifierTest extends TestCase
{
    #[DataProvider('daysUntilEventResultsForNoPriceProvidedProvider')]
    public function testModifyPriceWhenNoCalculatedPriceProvided(int $daysUntilEvent, int $baseAmount, TicketPrice $expectedTicketPrice): void {
        $eventBasicPrice = $this->createMock(EventBasicPrice::class);
        $eventBasicPrice->expects($this->once())->method('getAmount')->willReturn($baseAmount);
        $eventBasicPrice->expects($this->once())->method('getCurrency')->willReturn('PLN');

        $currentDate = new \DateTimeImmutable('2025-10-07');
        $eventDate = $currentDate->modify("+{$daysUntilEvent} days");

        $context = new PricingContext(
            $eventBasicPrice,
            TicketType::NORMAL,
            $eventDate,
            $currentDate
        );

        $result = EventTimeProximityModifier::modify($context);
        $this->assertEquals($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertEquals($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    public static function daysUntilEventResultsForNoPriceProvidedProvider(): array
    {
        return [
            [5, 10000, TicketPrice::create(15000, 'PLN')],
            [7, 10000, TicketPrice::create(15000, 'PLN')],
            [15, 10000, TicketPrice::create(13000, 'PLN')],
            [30, 10000, TicketPrice::create(13000, 'PLN')],
            [45, 10000, TicketPrice::create(10000, 'PLN')],
        ];
    }

    #[DataProvider('daysUntilEventResultsForPriceProvidedProvider')]
    public function testModifyPriceWhenCalculatedPriceProvided(int $daysUntilEvent, TicketPrice $providedPrice, TicketPrice $expectedPrice): void
    {
        $eventBasicPrice = $this->createMock(EventBasicPrice::class);

        $currentDate = new \DateTimeImmutable('2025-10-07');
        $eventDate = $currentDate->modify("+{$daysUntilEvent} days");

        $context = new PricingContext(
            $eventBasicPrice,
            TicketType::NORMAL,
            $eventDate,
            $currentDate
        );

        $result = EventTimeProximityModifier::modify($context, $providedPrice);
        $this->assertEquals($expectedPrice->getAmount(), $result->getAmount());
        $this->assertEquals($expectedPrice->getCurrency(), $result->getCurrency());
    }

    public static function daysUntilEventResultsForPriceProvidedProvider(): array
    {
        return [
            [5, TicketPrice::create(2000, 'PLN'), TicketPrice::create(3000, 'PLN')],
            [7, TicketPrice::create(2000, 'PLN'), TicketPrice::create(3000, 'PLN')],
            [15, TicketPrice::create(2000, 'PLN'), TicketPrice::create(2600, 'PLN')],
            [30, TicketPrice::create(2000, 'PLN'), TicketPrice::create(2600, 'PLN')],
            [45, TicketPrice::create(2000, 'PLN'), TicketPrice::create(2000, 'PLN')],
        ];
    }
}
