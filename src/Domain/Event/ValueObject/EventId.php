<?php

declare(strict_types=1);

namespace App\Domain\Event\ValueObject;

use Ramsey\Uuid\Uuid;

final class EventId
{
    public static function generate(): self
    {
        return new self(Uuid::uuid4()->toString());
    }
}