<?php

declare(strict_types=1);

namespace App\Domain\Ticket\ValueObject;

use App\Domain\Ticket\Service\PricingStrategy\PricingContext;
use App\Domain\Ticket\Service\PricingStrategy\PricingStrategyInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Embeddable]
readonly class TicketPrice
{
    private function __construct(
        #[ORM\Column(type: 'integer')]
        #[Groups(['ticket:read'])]
        private int $amount,

        #[ORM\Column(type: 'string', length: 3)]
        #[Groups(['ticket:read'])]
        private string $currency,
    ) {
    }

    public static function calculate(PricingContext $pricingContext, PricingStrategyInterface $strategy): TicketPrice
    {
        return $strategy->calculatePrice($pricingContext);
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

    public static function multiply(TicketPrice $ticketPrice, float $factor): self
    {
        return new self(
            (int) round($ticketPrice->getAmount() * $factor),
            $ticketPrice->getCurrency()
        );
    }

    public static function create(int $amount, string $currency): TicketPrice
    {
        return new self($amount, $currency);
    }
}
