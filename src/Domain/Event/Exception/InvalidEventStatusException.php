<?php

declare(strict_types=1);

namespace App\Domain\Event\Exception;

final class InvalidEventStatusException extends \DomainException
{
    public static function invalidEventStatus(string $status): self
    {
        return new self(sprintf("Event status equal to = '%s' is not supported", $status));
    }
}
