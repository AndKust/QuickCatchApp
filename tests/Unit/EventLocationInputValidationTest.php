<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Domain\Event\DTO\EventLocationInput;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class EventLocationInputValidationTest extends TestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        $this->validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();
    }

    public function testValidEventLocationInput(): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->city = 'Warszawa';
        $input->postalCode = '00-001';
        $input->country = 'Polska';

        $violations = $this->validator->validate($input);

        $this->assertCount(0, $violations);
    }

    public function testStreetBlankValidation(): void
    {
        $input = new EventLocationInput();
        $input->city = 'Warszawa';
        $input->postalCode = '00-001';
        $input->country = 'Polska';
        $input->street = '';

        $violations = $this->validator->validate($input);
        $streetViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'street');
        $this->assertCount(2, $streetViolations);
        $messages = array_map(fn($v) => $v->getMessage(), $streetViolations);
        $this->assertContains('Street is required.', $messages);
        $this->assertContains('Street must be at least 3 characters.', $messages);
    }

    public function testStreetMinLengthValidation(): void
    {
        $input = new EventLocationInput();
        $input->city = 'Warszawa';
        $input->postalCode = '00-001';
        $input->country = 'Polska';
        $input->street = 'ul';

        $violations = $this->validator->validate($input);
        $streetViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'street');
        $this->assertCount(1, $streetViolations);
        $this->assertEquals('Street must be at least 3 characters.', array_values($streetViolations)[0]->getMessage());
    }

    public function testStreetMaxLengthValidation(): void
    {
        $input = new EventLocationInput();
        $input->city = 'Warszawa';
        $input->postalCode = '00-001';
        $input->country = 'Polska';
        $input->street = str_repeat('a', 101);

        $violations = $this->validator->validate($input);
        $streetViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'street');
        $this->assertCount(1, $streetViolations);
        $this->assertEquals('Street cannot be longer than 100 characters.', array_values($streetViolations)[0]->getMessage());
    }

    public function testCityBlankValidation(): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->postalCode = '00-001';
        $input->country = 'Polska';
        $input->city = '';

        $violations = $this->validator->validate($input);
        $cityViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'city');
        $this->assertCount(2, $cityViolations);
        $messages = array_map(fn($v) => $v->getMessage(), $cityViolations);
        $this->assertContains('City is required.', $messages);
        $this->assertContains('City must be at least 2 characters.', $messages);
    }

    public function testCityMinLengthValidation(): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->postalCode = '00-001';
        $input->country = 'Polska';
        $input->city = 'a';

        $violations = $this->validator->validate($input);
        $cityViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'city');
        $this->assertCount(1, $cityViolations);
        $this->assertEquals('City must be at least 2 characters.', array_values($cityViolations)[0]->getMessage());
    }

    public function testCityMaxLengthValidation(): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->postalCode = '00-001';
        $input->country = 'Polska';
        $input->city = str_repeat('a', 51);

        $violations = $this->validator->validate($input);
        $cityViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'city');
        $this->assertCount(1, $violations);
        $this->assertEquals('City cannot be longer than 50 characters.', array_values($cityViolations)[0]->getMessage());
    }

    public function testPostalCodeValidation(): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->city = 'Warszawa';
        $input->country = 'Polska';

        $input->postalCode = '';
        $violations = $this->validator->validate($input);
        $this->assertCount(1, $violations);
        $this->assertEquals('Postal code is required.', $violations[0]->getMessage());

        $input->postalCode = '00001';
        $violations = $this->validator->validate($input);
        $this->assertCount(1, $violations);
        $this->assertEquals('Postal code must be in format XX-XXX.', $violations[0]->getMessage());

        $input->postalCode = '0-001';
        $violations = $this->validator->validate($input);
        $this->assertCount(1, $violations);
        $this->assertEquals('Postal code must be in format XX-XXX.', $violations[0]->getMessage());

        $input->postalCode = '00-0011';
        $violations = $this->validator->validate($input);
        $this->assertCount(1, $violations);
        $this->assertEquals('Postal code must be in format XX-XXX.', $violations[0]->getMessage());

        $input->postalCode = 'ab-cde';
        $violations = $this->validator->validate($input);
        $this->assertCount(1, $violations);
        $this->assertEquals('Postal code must be in format XX-XXX.', $violations[0]->getMessage());

        $input->postalCode = '00-001';
        $violations = $this->validator->validate($input);
        $this->assertCount(0, $violations);
    }

    public function testCountryBlankValidation(): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->city = 'Warszawa';
        $input->postalCode = '00-001';
        $input->country = '';

        $violations = $this->validator->validate($input);
        $countryViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'country');
        $this->assertCount(2, $countryViolations);
        $messages = array_map(fn($v) => $v->getMessage(), $countryViolations);
        $this->assertContains('Country is required.', $messages);
        $this->assertContains('Country must be at least 2 characters.', $messages);
    }

    public function testCountryMinLengthValidation(): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->city = 'Warszawa';
        $input->postalCode = '00-001';
        $input->country = 'P';

        $violations = $this->validator->validate($input);
        $countryViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'country');
        $this->assertCount(1, $countryViolations);
        $this->assertEquals('Country must be at least 2 characters.', array_values($countryViolations)[0]->getMessage());
    }

    public function testCountryMaxLengthValidation(): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->city = 'Warszawa';
        $input->postalCode = '00-001';
        $input->country = str_repeat('a', 51);

        $violations = $this->validator->validate($input);
        $countryViolations = array_filter(iterator_to_array($violations), fn($v) => $v->getPropertyPath() === 'country');
        $this->assertCount(1, $countryViolations);
        $this->assertEquals('Country cannot be longer than 50 characters.', array_values($countryViolations)[0]->getMessage());
    }

    public function testMultipleValidationErrors(): void
    {
        $input = new EventLocationInput();
        $input->street = '';
        $input->city = '';
        $input->postalCode = 'invalid';
        $input->country = '';

        $violations = $this->validator->validate($input);
        $this->assertGreaterThanOrEqual(4, count($violations));

        $messages = [];
        foreach ($violations as $violation) {
            $messages[] = $violation->getMessage();
        }

        $this->assertContains('Street is required.', $messages);
        $this->assertContains('City is required.', $messages);
        $this->assertContains('Postal code must be in format XX-XXX.', $messages);
        $this->assertContains('Country is required.', $messages);
    }

    public static function validPostalCodeProvider(): array
    {
        return [
            ['00-001'],
            ['12-345'],
            ['99-999'],
            ['01-234'],
        ];
    }

    #[DataProvider('validPostalCodeProvider')]
    public function testValidPostalCodes(string $postalCode): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->city = 'Warszawa';
        $input->postalCode = $postalCode;
        $input->country = 'Polska';

        $violations = $this->validator->validate($input);
        $this->assertCount(0, $violations);
    }

    public static function invalidPostalCodeProvider(): array
    {
        return [
            ['00001'],
            ['0-001'],
            ['00-0011'],
            ['ab-cde'],
            ['123-45'],
            ['12-34'],
            ['1-234'],
            ['00-12a'],
            ['0a-123'],
        ];
    }

    #[DataProvider('invalidPostalCodeProvider')]
    public function testInvalidPostalCodes(string $postalCode): void
    {
        $input = new EventLocationInput();
        $input->street = 'ul. Przykładowa 123';
        $input->city = 'Warszawa';
        $input->postalCode = $postalCode;
        $input->country = 'Polska';

        $violations = $this->validator->validate($input);
        $this->assertCount(1, $violations);
        $this->assertEquals('Postal code must be in format XX-XXX.', $violations[0]->getMessage());
    }
}