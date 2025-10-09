<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Exception;

final class InvalidPricingStrategyException extends \DomainException
{
    public static function invalidPricingStrategy(string $strategyName): self
    {
        return new self(sprintf("Pricing strategy equal to = '%s' is not supported", $strategyName));
    }
}
