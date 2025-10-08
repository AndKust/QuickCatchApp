<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ticket\ValueObject;

use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\Service\PricingStrategy\PricingStrategyInterface;
use App\Domain\Ticket\ValueObject\TicketPrice;
use PHPUnit\Framework\TestCase;

class TicketPriceTest extends TestCase
{
    public function testCalculateUsesStrategyToCreateTicketPrice(): void
    {
        $pricingContext = $this->createMock(PricingContext::class);
        $strategy = $this->createMock(PricingStrategyInterface::class);

        $mockReturnPrice = $this->createTicketPrice(10000, 'PLN');
        $strategy->expects($this->once())
            ->method('calculatePrice')
            ->with($pricingContext)
            ->willReturn($mockReturnPrice);

        $result = TicketPrice::calculate($pricingContext, $strategy);

        $expectedPrice = $this->createTicketPrice(10000, 'PLN');
        $this->assertTrue($result->isEqual($expectedPrice));
    }

    public function testGetAmountReturnsCorrectValue(): void
    {
        $ticketPrice = $this->createTicketPrice(15000, 'PLN');

        $this->assertSame(15000, $ticketPrice->getAmount());
    }

    public function testGetCurrencyReturnsCorrectValue(): void
    {
        $ticketPrice = $this->createTicketPrice(20000, 'EUR');

        $this->assertSame('EUR', $ticketPrice->getCurrency());
    }

    public function testIsEqualReturnsTrueForSameValues(): void
    {
        $price1 = $this->createTicketPrice(30000, 'PLN');
        $price2 = $this->createTicketPrice(30000, 'PLN');

        $this->assertTrue($price1->isEqual($price2));
    }

    public function testIsEqualReturnsFalseForDifferentAmount(): void
    {
        $price1 = $this->createTicketPrice(30000, 'PLN');
        $price2 = $this->createTicketPrice(40000, 'PLN');

        $this->assertFalse($price1->isEqual($price2));
    }

    public function testIsEqualReturnsFalseForDifferentCurrency(): void
    {
        $price1 = $this->createTicketPrice(30000, 'PLN');
        $price2 = $this->createTicketPrice(30000, 'EUR');

        $this->assertFalse($price1->isEqual($price2));
    }

    public function testMultiplyWithFactor(): void
    {
        $ticketPrice = TicketPrice::create(10000, 'PLN');

        $result = TicketPrice::multiply($ticketPrice, 1.5);

        $this->assertSame(15000, $result->getAmount());
        $this->assertSame('PLN', $result->getCurrency());
    }

    public function testMultiplyRoundsCorrectly(): void
    {
        $ticketPrice = TicketPrice::create(10000, 'PLN');

        $result = TicketPrice::multiply($ticketPrice, 1.234);

        $this->assertSame(12340, $result->getAmount());
    }

    public function testMultiplyWithZeroFactor(): void
    {
        $ticketPrice = TicketPrice::create(10000, 'PLN');

        $result = TicketPrice::multiply($ticketPrice, 0.0);

        $this->assertSame(0, $result->getAmount());
        $this->assertSame('PLN', $result->getCurrency());
    }

    public function testMultiplyPreservesCurrency(): void
    {
        $ticketPrice = TicketPrice::create(5000, 'EUR');

        $result = TicketPrice::multiply($ticketPrice, 2.0);

        $this->assertSame(10000, $result->getAmount());
        $this->assertSame('EUR', $result->getCurrency());
    }

    private function createTicketPrice(int $amount, string $currency): TicketPrice
    {
        $ticketPrice = TicketPrice::create($amount, $currency);
        return TicketPrice::multiply($ticketPrice, 1.0);
    }
}
