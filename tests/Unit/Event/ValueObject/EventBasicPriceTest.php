<?php

declare(strict_types=1);

namespace App\Tests\Unit\Event\ValueObject;

use App\Domain\Event\Exception\EventBasicPriceException;
use App\Domain\Event\ValueObject\EventBasicPrice;
use PHPUnit\Framework\TestCase;

class EventBasicPriceTest extends TestCase
{
    public function testCreateValidEventBasicPrice(): void
    {
        $price = new EventBasicPrice(10000, 'PLN');

        $this->assertEquals(10000, $price->getAmount());
        $this->assertEquals('PLN', $price->getCurrency());
    }

    public function testThrowsExceptionForZeroAmount(): void
    {
        $this->expectException(EventBasicPriceException::class);
        $this->expectExceptionMessage('Event price must be positive.');

        new EventBasicPrice(0, 'PLN');
    }

    public function testThrowsExceptionForNegativeAmount(): void
    {
        $this->expectException(EventBasicPriceException::class);
        $this->expectExceptionMessage('Event price must be positive.');

        new EventBasicPrice(-100, 'PLN');
    }

    public function testAcceptsMinimumValidAmount(): void
    {
        $price = new EventBasicPrice(1, 'PLN');

        $this->assertEquals(1, $price->getAmount());
    }

    public function testAcceptsLargeAmount(): void
    {
        $price = new EventBasicPrice(999999999, 'PLN');

        $this->assertEquals(999999999, $price->getAmount());
    }
}
