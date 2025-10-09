<?php

declare(strict_types=1);

namespace App\Domain\Event\ValueObject;

use App\Domain\Event\Exception\EventBasicPriceException;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Embeddable]
readonly class EventBasicPrice
{
    public function __construct(
        #[ORM\Column(type: 'integer')]
        #[Groups(['event:read'])]
        private int $amount,

        #[ORM\Column(type: 'string', length: 3)]
        #[Groups(['event:read'])]
        private string $currency
    ) {
        $this->validateAmount($amount);
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    private function validateAmount(int $amount): void
    {
        if ($amount <= 0) {
            throw EventBasicPriceException::amountMustBePositive();
        }
    }
}
