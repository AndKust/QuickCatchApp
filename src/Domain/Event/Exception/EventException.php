<?php

declare(strict_types=1);

namespace App\Domain\Event\Exception;

final class EventException extends \DomainException
{
    public static function titleCannotBeEmpty(): self
    {
        return new self('Event title cannot be empty.');
    }

    public static function titleMaximumLength(): self
    {
        return new self('Event title cannot be longer than 100 characters.');
    }

    public static function descriptionMaximumLength(): self
    {
        return new self('Event description cannot be longer than 65535 characters.');
    }
}
