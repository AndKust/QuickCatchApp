<?php

declare(strict_types=1);

namespace App\Domain\Event\Exception;

final class EventNotFoundException extends \DomainException
{
    public static function withUuid(string $uuid): self
    {
        return new self(sprintf('Event with UUID "%s" not found.', $uuid));
    }
}
