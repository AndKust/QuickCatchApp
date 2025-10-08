<?php


declare(strict_types=1);

namespace App\Tests\Unit\Ticket\Service\PricingStrategy;

use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\Service\PricingStrategy\TicketPricingFixedPriceStrategy;
use App\Domain\Ticket\ValueObject\TicketPrice;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TicketPricingFixedPriceStrategyTest extends TestCase
{
    #[DataProvider('calculatedPriceForAllTypeTicketsProvider')]
    public function testCalculatePricePerTicketPrice(TicketType $ticketType, TicketPrice $expectedTicketPrice): void
    {
        $eventBasicPrice = new EventBasicPrice(10000, 'PLN');
        $eventDate = new \DateTimeImmutable('2024-12-31 20:00:00');
        $purchaseDateTenDaysBeforeEvent = new \DateTimeImmutable('2024-12-22 10:00:00');

        $context = new PricingContext(
            $eventBasicPrice,
            $ticketType,
            $eventDate,
            $purchaseDateTenDaysBeforeEvent
        );

        $strategy = new TicketPricingFixedPriceStrategy();
        $result = $strategy->calculatePrice($context);

        $this->assertSame($expectedTicketPrice->getAmount(), $result->getAmount());
        $this->assertSame($expectedTicketPrice->getCurrency(), $result->getCurrency());
    }

    public static function calculatedPriceForAllTypeTicketsProvider(): \Generator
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
