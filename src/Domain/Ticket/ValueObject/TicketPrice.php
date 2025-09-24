<?php

declare(strict_types=1);

namespace App\Domain\Ticket\ValueObject;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
readonly class TicketPrice
{
    private function __construct(
        #[ORM\Column(type: 'integer')]
        private int $amount,

        #[ORM\Column(type: 'string', length: 3)]
        private string $currency
    ) {
    }

    public static function calculate(int $amount, string $currency): TicketPrice
    {
        return new self($amount, $currency);
    }

    public function isEqual(TicketPrice $otherTicketPrice): bool
    {
        return $this == $otherTicketPrice;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}
