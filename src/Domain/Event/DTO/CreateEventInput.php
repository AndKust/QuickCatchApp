<?php

declare(strict_types=1);

namespace App\Domain\Event\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreateEventInput
{
    #[Assert\NotBlank(message: 'Title is required.')]
    #[Assert\Length(
        min: 1,
        max: 100,
        minMessage: 'Title must be at least {{ limit }} character.',
        maxMessage: 'Title cannot be longer than {{ limit }} characters.'
    )]
    public string $title;

    #[Assert\NotBlank(message: 'Start date is required.')]
    #[Assert\Type(\DateTimeImmutable::class)]
    #[Assert\GreaterThan('now', message: 'Start date must be in the future.')]
    public \DateTimeImmutable $startDate;

    #[Assert\NotBlank(message: 'End date is required.')]
    #[Assert\Type(\DateTimeImmutable::class)]
    #[Assert\GreaterThan(
        propertyPath: 'startDate',
        message: 'End date must be after start date.'
    )]
    public \DateTimeImmutable $endDate;

    #[Assert\NotNull(message: 'Location is required.')]
    #[Assert\Valid]
    public EventLocationInput $location;

    #[Assert\NotBlank(message: 'Status is required.')]
    public string $status;

    #[Assert\Length(
        max: 65535,
        maxMessage: 'Description cannot be longer than {{ limit }} characters.'
    )]
    public ?string $description = null;

    #[Assert\NotBlank(message: 'Basic price is required.')]
    #[Assert\Positive(message: 'Basic price must be positive.')]
    public int $basicPrice;

    #[Assert\NotBlank(message: 'Calculation strategy is required.')]
    public string $calculationStrategy;
}
