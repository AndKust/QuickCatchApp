<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ticket\Service\PricingStrategy;

use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\Service\PricingStrategy\TicketPricingRisingPriceStrategy;
use App\Domain\Ticket\ValueObject\TicketPrice;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TicketPricingRisingPriceStrategyTest extends TestCase
{
    #[DataProvider('calculatedPriceForVeryCloseEventProvider')]
    public function testCalculatePriceForVeryCloseEvent(TicketType $ticketType, TicketPrice $expectedTicketPrice): void
    {
        $eventBasicPrice = new EventBasicPrice(10000, 'PLN');
        $eventDate = new \DateTimeImmutable('2024-12-31 20:00:00');
        $purchaseDateTwoDaysBeforeEvent = new \DateTimeImmutable('2024-12-29 10:00:00');

        $context = new PricingContext(
            $eventBasicPrice,
            $ticketType,
            $eventDate,
            $purchaseDateTwoDaysBeforeEvent
        );

        $strategy = new TicketPricingRisingPriceStrategy();
        $result = $strategy->calculatePrice($context);

        $this->assertSame($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertSame($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    #[DataProvider('calculatedPriceForMediumDistanceEventProvider')]
    public function testCalculatePriceForMediumDistanceEvent(TicketType $ticketType, TicketPrice $expectedTicketPrice): void
    {
        $eventBasicPrice = new EventBasicPrice(10000, 'PLN');
        $eventDate = new \DateTimeImmutable('2024-12-31 20:00:00');
        $purchaseDateSixteenDaysBeforeEvent = new \DateTimeImmutable('2024-12-15 10:00:00'); // 16 days before (≤ 30 days)

        $context = new PricingContext(
            $eventBasicPrice,
            $ticketType,
            $eventDate,
            $purchaseDateSixteenDaysBeforeEvent
        );

        $strategy = new TicketPricingRisingPriceStrategy();
        $result = $strategy->calculatePrice($context);

        $this->assertSame($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertSame($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    #[DataProvider('calculatedPriceForFarEventProvider')]
    public function testCalculatePriceForFarEvent(TicketType $ticketType, TicketPrice $expectedTicketPrice): void
    {
        $eventBasicPrice = new EventBasicPrice(10000, 'PLN');
        $eventDate = new \DateTimeImmutable('2024-12-31 20:00:00');
        $purchaseDateSixtyDaysBeforeEvent = new \DateTimeImmutable('2024-11-01 10:00:00');

        $context = new PricingContext(
            $eventBasicPrice,
            $ticketType,
            $eventDate,
            $purchaseDateSixtyDaysBeforeEvent
        );

        $strategy = new TicketPricingRisingPriceStrategy();
        $result = $strategy->calculatePrice($context);

        $this->assertSame($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertSame($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    #[DataProvider('calculatedPriceForVeryCloseEventProvider')]
    public function testCalculatePriceAt7DaysBoundary(TicketType $ticketType, TicketPrice $expectedTicketPrice): void
    {
        $eventBasicPrice = new EventBasicPrice(10000, 'PLN');
        $eventDate = new \DateTimeImmutable('2024-12-31 20:00:00');
        $purchaseDateExactly7DaysBeforeEvent = new \DateTimeImmutable('2024-12-24 20:00:00');

        $context = new PricingContext(
            $eventBasicPrice,
            $ticketType,
            $eventDate,
            $purchaseDateExactly7DaysBeforeEvent
        );

        $strategy = new TicketPricingRisingPriceStrategy();
        $result = $strategy->calculatePrice($context);

        $this->assertSame($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertSame($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    #[DataProvider('calculatedPriceForMediumDistanceEventProvider')]
    public function testCalculatePriceAt30DaysBoundary(TicketType $ticketType, TicketPrice $expectedTicketPrice): void
    {
        $eventBasicPrice = new EventBasicPrice(10000, 'PLN');
        $eventDate = new \DateTimeImmutable('2024-12-31 20:00:00');
        $purchaseDateExactly30DaysBeforeEvent = new \DateTimeImmutable('2024-12-01 20:00:00');

        $context = new PricingContext(
            $eventBasicPrice,
            $ticketType,
            $eventDate,
            $purchaseDateExactly30DaysBeforeEvent
        );

        $strategy = new TicketPricingRisingPriceStrategy();
        $result = $strategy->calculatePrice($context);

        $this->assertSame($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertSame($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    public function testCalculatePriceWithDifferentCurrency(): void
    {
        $eventBasicPrice = new EventBasicPrice(5000, 'EUR');
        $eventDate = new \DateTimeImmutable('2024-12-31 20:00:00');
        $purchaseDateThreeDaysBeforeEvent = new \DateTimeImmutable('2024-12-29 10:00:00');

        $context = new PricingContext(
            $eventBasicPrice,
            TicketType::NORMAL,
            $eventDate,
            $purchaseDateThreeDaysBeforeEvent
        );

        $strategy = new TicketPricingRisingPriceStrategy();
        $result = $strategy->calculatePrice($context);

        $expectedTicketPrice = TicketPrice::create(7500, 'EUR');
        $this->assertSame($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertSame($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    public static function calculatedPriceForVeryCloseEventProvider(): \Generator
    {
        $expectedTicketPrice =
            [
                TicketType::NORMAL->name => TicketPrice::create(15000, 'PLN'),
                TicketType::PREMIUM->name => TicketPrice::create(18000, 'PLN'),
                TicketType::DISCOUNTED_TICKET->name => TicketPrice::create(12000, 'PLN'),
                TicketType::VIP->name => TicketPrice::create(37500, 'PLN'),
            ];

        foreach (TicketType::cases() as $ticketType) {
            yield [$ticketType, $expectedTicketPrice[$ticketType->name]];
        }
    }

    public static function calculatedPriceForMediumDistanceEventProvider(): \Generator
    {
        $expectedTicketPrice =
            [
                TicketType::NORMAL->name => TicketPrice::create(13000, 'PLN'),
                TicketType::PREMIUM->name => TicketPrice::create(15600, 'PLN'),
                TicketType::DISCOUNTED_TICKET->name => TicketPrice::create(10400, 'PLN'),
                TicketType::VIP->name => TicketPrice::create(32500, 'PLN'),
            ];

        foreach (TicketType::cases() as $ticketType) {
            yield [$ticketType, $expectedTicketPrice[$ticketType->name]];
        }
    }

    public static function calculatedPriceForFarEventProvider(): \Generator
    {
        $expectedTicketPrice =
            [
                TicketType::NORMAL->name => TicketPrice::create(10000, 'PLN'),
                TicketType::PREMIUM->name => TicketPrice::create(12000, 'PLN'),
                TicketType::DISCOUNTED_TICKET->name => TicketPrice::create(8000, 'PLN'),
                TicketType::VIP->name => TicketPrice::create(25000, 'PLN'),
            ];

        foreach (TicketType::cases() as $ticketType) {
            yield [$ticketType, $expectedTicketPrice[$ticketType->name]];
        }
    }
}
