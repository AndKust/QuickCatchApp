<?php

declare(strict_types=1);

namespace App\Domain\Event\Exception;

final class EventLocationException extends \DomainException
{
    public static function streetMustHasMinimumLong(int $charactersNumber): self
    {
        return new self(sprintf('Street must be at least %d characters.', $charactersNumber));
    }

    public static function streetMustHasMaximumLong(int $charactersNumber): self
    {
        return new self(sprintf('Street cannot be longer than %d characters.', $charactersNumber));
    }

    public static function cityMustHasMinimumLong(int $charactersNumber): self
    {
        return new self(sprintf('City must be at least %d characters.', $charactersNumber));
    }

    public static function cityMustHasMaximumLong(int $charactersNumber): self
    {
        return new self(sprintf('City cannot be longer than %d characters.', $charactersNumber));
    }

    public static function invalidPostalCodeFormat(): self
    {
        return new self('Postal code must be in format XX-XXX.');
    }

    public static function countryMustHasMinimumLong(int $charactersNumber): self
    {
        return new self(sprintf('Country must be at least %d characters.', $charactersNumber));
    }

    public static function countryMustHasMaximumLong(int $charactersNumber): self
    {
        return new self(sprintf('Country cannot be longer than %d characters.', $charactersNumber));
    }
}