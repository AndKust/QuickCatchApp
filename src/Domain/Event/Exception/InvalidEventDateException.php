<?php

declare(strict_types=1);

namespace App\Domain\Event\Exception;

final class InvalidEventDateException extends \DomainException
{
    public static function endDateBeforeStartDate(): self
    {
        return new self('Event end date must be after start date.');
    }
}