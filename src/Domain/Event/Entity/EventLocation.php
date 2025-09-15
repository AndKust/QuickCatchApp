<?php

declare(strict_types=1);

namespace App\Domain\Event\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Embeddable]
final readonly class EventLocation
{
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
