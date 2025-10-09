<?php

declare(strict_types=1);

namespace App\Domain\Event\ValueObject;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Embeddable]
final readonly class EventLocation
{
    private const int MIN_STREET_LENGTH = 3;
    private const int MAX_STREET_LENGTH = 100;
    private const int MIN_CITY_LENGTH = 2;
    private const int MAX_CITY_LENGTH = 50;
    private const int MIN_COUNTRY_LENGTH = 2;
    private const int MAX_COUNTRY_LENGTH = 50;
    private const string POSTAL_CODE_PATTERN = '/^\d{2}-\d{3}$/';

    public function __construct(
        #[ORM\Column(type: 'string', length: 100)]
        #[Groups(['event:read'])]
        private string $street,

        #[ORM\Column(type: 'string', length: 50)]
        #[Groups(['event:read'])]
        private string $city,

        #[ORM\Column(type: 'string', length: 6)]
        #[Groups(['event:read'])]
        private string $postalCode,

        #[ORM\Column(type: 'string', length: 50)]
        #[Groups(['event:read'])]
        private string $country)
    {
        $this->validateStreet($street);
        $this->validateCity($city);
        $this->validatePostalCode($postalCode);
        $this->validateCountry($country);
    }

    private function validateStreet(string $street): void
    {
        $length = mb_strlen(trim($street));
        if ($length < self::MIN_STREET_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('Street must be at least %d characters.', self::MIN_STREET_LENGTH)
            );
        }
        if ($length > self::MAX_STREET_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('Street cannot be longer than %d characters.', self::MAX_STREET_LENGTH)
            );
        }
    }

    private function validateCity(string $city): void
    {
        $length = mb_strlen(trim($city));
        if ($length < self::MIN_CITY_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('City must be at least %d characters.', self::MIN_CITY_LENGTH)
            );
        }
        if ($length > self::MAX_CITY_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('City cannot be longer than %d characters.', self::MAX_CITY_LENGTH)
            );
        }
    }

    private function validatePostalCode(string $postalCode): void
    {
        if (!preg_match(self::POSTAL_CODE_PATTERN, $postalCode)) {
            throw new \InvalidArgumentException('Postal code must be in format XX-XXX.');
        }
    }

    private function validateCountry(string $country): void
    {
        $length = mb_strlen(trim($country));
        if ($length < self::MIN_COUNTRY_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('Country must be at least %d characters.', self::MIN_COUNTRY_LENGTH)
            );
        }
        if ($length > self::MAX_COUNTRY_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('Country cannot be longer than %d characters.', self::MAX_COUNTRY_LENGTH)
            );
        }
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function getCountry(): string
    {
        return $this->country;
    }
}