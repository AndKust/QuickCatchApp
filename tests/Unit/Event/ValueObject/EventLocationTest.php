<?php

declare(strict_types=1);

namespace App\Tests\Unit\Event\ValueObject;

use App\Domain\Event\Exception\EventLocationException;
use App\Domain\Event\ValueObject\EventLocation;
use PHPUnit\Framework\TestCase;

class EventLocationTest extends TestCase
{
    public function testCreateValidEventLocation(): void
    {
        $location = new EventLocation(
            'ul. Przykładowa 123',
            'Warszawa',
            '00-001',
            'Polska'
        );

        $this->assertEquals('ul. Przykładowa 123', $location->getStreet());
        $this->assertEquals('Warszawa', $location->getCity());
        $this->assertEquals('00-001', $location->getPostalCode());
        $this->assertEquals('Polska', $location->getCountry());
    }

    public function testThrowsExceptionForEmptyStreet(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Street must be at least 3 characters.');

        new EventLocation('', 'Warszawa', '00-001', 'Polska');
    }

    public function testThrowsExceptionForTooShortStreet(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Street must be at least 3 characters.');

        new EventLocation('ab', 'Warszawa', '00-001', 'Polska');
    }

    public function testThrowsExceptionForTooLongStreet(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Street cannot be longer than 100 characters.');

        new EventLocation(str_repeat('a', 101), 'Warszawa', '00-001', 'Polska');
    }

    public function testThrowsExceptionForEmptyCity(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('City must be at least 2 characters.');

        new EventLocation('ul. Testowa 1', '', '00-001', 'Polska');
    }

    public function testThrowsExceptionForTooShortCity(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('City must be at least 2 characters.');

        new EventLocation('ul. Testowa 1', 'W', '00-001', 'Polska');
    }

    public function testThrowsExceptionForTooLongCity(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('City cannot be longer than 50 characters.');

        new EventLocation('ul. Testowa 1', str_repeat('a', 51), '00-001', 'Polska');
    }

    public function testThrowsExceptionForInvalidPostalCodeFormat(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Postal code must be in format XX-XXX.');

        new EventLocation('ul. Testowa 1', 'Warszawa', '00001', 'Polska');
    }

    public function testThrowsExceptionForPostalCodeWithLetters(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Postal code must be in format XX-XXX.');

        new EventLocation('ul. Testowa 1', 'Warszawa', 'ab-cde', 'Polska');
    }

    public function testThrowsExceptionForEmptyCountry(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Country must be at least 2 characters.');

        new EventLocation('ul. Testowa 1', 'Warszawa', '00-001', '');
    }

    public function testThrowsExceptionForTooShortCountry(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Country must be at least 2 characters.');

        new EventLocation('ul. Testowa 1', 'Warszawa', '00-001', 'P');
    }

    public function testThrowsExceptionForTooLongCountry(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Country cannot be longer than 50 characters.');

        new EventLocation('ul. Testowa 1', 'Warszawa', '00-001', str_repeat('a', 51));
    }

    public function testAcceptsValidPolishPostalCodes(): void
    {
        $validCodes = ['00-001', '12-345', '99-999', '01-234'];

        foreach ($validCodes as $code) {
            $location = new EventLocation('ul. Testowa 1', 'Warszawa', $code, 'Polska');
            $this->assertEquals($code, $location->getPostalCode());
        }
    }

    public function testHandlesWhitespaceInStreet(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Street must be at least 3 characters.');

        new EventLocation('       ', 'Warszawa', '00-001', 'Polska');
    }

    public function testHandlesWhitespaceInCity(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('City must be at least 2 characters.');

        new EventLocation('ul. Testowa 1', '  ', '00-001', 'Polska');
    }

    public function testHandlesWhitespaceInCountry(): void
    {
        $this->expectException(EventLocationException::class);
        $this->expectExceptionMessage('Country must be at least 2 characters.');

        new EventLocation('ul. Testowa 1', 'Warszawa', '00-001', '  ');
    }
}