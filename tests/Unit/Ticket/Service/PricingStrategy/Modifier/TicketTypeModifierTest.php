<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ticket\Service\PricingStrategy\Modifier;

use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\PricingStrategy\Modifier\TicketTypeModifier;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\ValueObject\TicketPrice;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TicketTypeModifierTest extends TestCase
{
    #[DataProvider('ticketTypeResultsForNoPriceProvidedProvider')]
    public function testModifyPriceWhenNoCalculatedPriceProvided(TicketType $ticketType, int $baseAmount, TicketPrice $expectedTicketPrice): void {
        $eventBasicPrice = $this->createMock(EventBasicPrice::class);
        $eventBasicPrice->expects($this->once())->method('getAmount')->willReturn($baseAmount);
        $eventBasicPrice->expects($this->once())->method('getCurrency')->willReturn('PLN');

        $context = new PricingContext(
            $eventBasicPrice,
            $ticketType,
            new \DateTimeImmutable('2025-10-15'),
            new \DateTimeImmutable('2025-10-07')
        );

        $result = TicketTypeModifier::modify($context);
        $this->assertEquals($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertEquals($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    public static function ticketTypeResultsForNoPriceProvidedProvider(): array
    {
        return [
            [TicketType::NORMAL, 10000, TicketPrice::create(10000, 'PLN')],
            [TicketType::PREMIUM, 10000, TicketPrice::create(12000, 'PLN')],
            [TicketType::VIP, 10000, TicketPrice::create(25000, 'PLN')],
            [TicketType::DISCOUNTED_TICKET, 10000, TicketPrice::create(8000, 'PLN')],
        ];
    }

    #[DataProvider('ticketTypeResultsForPriceProvidedProvider')]
    public function testModifyPriceWhenCalculatedPriceProvided(TicketType $ticketType, TicketPrice $providedPrice, TicketPrice $expectedPrice): void
    {
        $eventBasicPrice = $this->createMock(EventBasicPrice::class);

        $context = new PricingContext(
            $eventBasicPrice,
            $ticketType,
            new \DateTimeImmutable('2025-10-15'),
            new \DateTimeImmutable('2025-10-07')
        );

        $result = TicketTypeModifier::modify($context, $providedPrice);
        $this->assertEquals($expectedPrice->getAmount(), $result->getAmount());
        $this->assertEquals($expectedPrice->getCurrency(), $result->getCurrency());
    }

    public static function ticketTypeResultsForPriceProvidedProvider(): array
    {
        return [
            [TicketType::NORMAL, TicketPrice::create(2000, 'PLN'), TicketPrice::create(2000, 'PLN')],
            [TicketType::PREMIUM, TicketPrice::create(2000, 'PLN'), TicketPrice::create(2400, 'PLN')],
            [TicketType::VIP, TicketPrice::create(2000, 'PLN'), TicketPrice::create(5000, 'PLN')],
            [TicketType::DISCOUNTED_TICKET, TicketPrice::create(2000, 'PLN'), TicketPrice::create(1600, 'PLN')],
        ];
    }
}
