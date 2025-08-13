<?php

namespace App\Domain\Event\DTO;

use Symfony\Component\Validator\Constraints as Assert;
use App\Domain\Event\Enum\EventStatus;

class EventLocationInput
{
    #[Assert\NotBlank(message: 'Street is required.')]
    #[Assert\Length(min: 3, max: 100,
        minMessage: 'Street must be at least {{ limit }} characters.',
        maxMessage: 'Street cannot be longer than {{ limit }} characters.')]
    public string $street;

    #[Assert\NotBlank(message: 'City is required.')]
    #[Assert\Length(min: 2, max: 50,
        minMessage: 'City must be at least {{ limit }} characters.',
        maxMessage: 'City cannot be longer than {{ limit }} characters.')]
    public string $city;

    #[Assert\NotBlank(message: 'Postal code is required.')]
    #[Assert\Regex(
        pattern: '/^\d{2}-\d{3}$/',
        message: 'Postal code must be in format XX-XXX.'
    )]
    public string $postalCode;

    #[Assert\NotBlank(message: 'Country is required.')]
    #[Assert\Length(min: 2, max: 50,
        minMessage: 'Country must be at least {{ limit }} characters.',
        maxMessage: 'Country cannot be longer than {{ limit }} characters.')]
    public string $country;
}
