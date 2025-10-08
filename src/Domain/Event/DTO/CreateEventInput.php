<?php

namespace App\Domain\Event\DTO;

use Symfony\Component\Validator\Constraints as Assert;
use App\Domain\Event\Enum\EventStatus;

class CreateEventInput
{
    #[Assert\NotBlank(message: 'Title is required.')]
    #[Assert\Length(min: 2, max: 100)]
    public string $title;

    #[Assert\NotBlank]
    #[Assert\Type(\DateTimeInterface::class)]
    #[Assert\GreaterThan('now')]
    public \DateTimeImmutable $startDate;

    #[Assert\NotBlank]
    #[Assert\Type(\DateTimeInterface::class)]
//    #[Assert\GreaterThan(propertyPath: 'startDate')]
    public \DateTimeImmutable $endDate;

    #[Assert\Valid]
    public EventLocationInput $location;

    #[Assert\NotBlank]
//    #[Assert\Choice(callback: [EventStatus::class, 'cases'])]
    public string $status;

    public string $description;

    #[Assert\Positive]
    public int $basicPrice;

    #[Assert\NotBlank(message: 'Calculation strategy is required.')]
    public string $calculationStrategy;
}
