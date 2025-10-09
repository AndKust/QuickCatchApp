<?php

declare(strict_types=1);

namespace App\Domain\Event\Exception;

final class EventBasicPriceException extends \DomainException
{
    public static function amountMustBePositive(): self
    {
        return new self('Event price must be positive.');
    }
}