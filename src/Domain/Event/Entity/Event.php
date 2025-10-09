<?php

declare(strict_types=1);

namespace App\Domain\Event\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Domain\Event\DTO\CreateEventInput;
use App\Domain\Event\Enum\EventStatus;
use App\Domain\Event\Exception\EventException;
use App\Domain\Event\Exception\InvalidEventDateException;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Event\ValueObject\EventLocation;
use App\Domain\Ticket\Entity\Ticket;
use App\Domain\Ticket\Enum\PricingStrategyType;
use App\Domain\Ticket\Service\PricingStrategy\PricingStrategyInterface;
use App\Infrastructure\Api\Processor\CreateEventProcessor;
use App\Infrastructure\Doctrine\Trait\UuidTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiResource(
    operations: [
        new Get(),
        new Get(uriTemplate: '/events/{uuid}'),
        new GetCollection(uriTemplate: '/events'),
        new Post(
            uriTemplate: '/events',
            input: CreateEventInput::class,
            processor: CreateEventProcessor::class
        ),
    ],
    normalizationContext: ['groups' => ['event:read']],
)]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Event
{
    use UuidTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[ApiProperty(identifier: false)]
    private ?int $id;

    #[ORM\OneToMany(targetEntity: Ticket::class, mappedBy: 'event')]
    private Collection $tickets;

    public function __construct(
        #[ORM\Column(type: 'string', length: 100)]
        #[Groups(['event:read'])]
        private readonly string $title,

        #[ORM\Column(type: 'datetime_immutable')]
        #[Groups(['event:read'])]
        private readonly \DateTimeImmutable $startDate,

        #[ORM\Column(type: 'datetime_immutable')]
        #[Groups(['event:read'])]
        private readonly \DateTimeImmutable $endDate,

        #[ORM\Embedded(class: EventLocation::class)]
        #[Groups(['event:read'])]
        private readonly EventLocation $location,

        #[ORM\Column(enumType: EventStatus::class)]
        #[Groups(['event:read'])]
        private readonly EventStatus $status,

        #[ORM\Column(type: 'text', nullable: true)]
        #[Groups(['event:read'])]
        private readonly ?string $description,

        #[ORM\Embedded(class: EventBasicPrice::class)]
        #[Groups(['event:read'])]
        private readonly EventBasicPrice $basicPrice,

        #[ORM\Column(nullable: false, enumType: PricingStrategyType::class)]
        #[Groups(['event:read'])]
        private readonly PricingStrategyType $pricingStrategyType
    ) {
        $this->validateTitle($title);
        $this->validateDescription($description);
        $this->validateEndDateIsAfterStartDate($startDate, $endDate);
        $this->tickets = new ArrayCollection();
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStartDate(): \DateTimeImmutable
    {
        return $this->startDate;
    }

    public function getEndDate(): \DateTimeImmutable
    {
        return $this->endDate;
    }

    public function getLocation(): EventLocation
    {
        return $this->location;
    }

    public function getStatus(): EventStatus
    {
        return $this->status;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getBasicPrice(): EventBasicPrice
    {
        return $this->basicPrice;
    }

    public function getPricingStrategy(): PricingStrategyInterface
    {
        return $this->pricingStrategyType->getStrategy();
    }

    public function getPricingStrategyType(): PricingStrategyType
    {
        return $this->pricingStrategyType;
    }

    public function getTickets(): Collection
    {
        return $this->tickets;
    }

    private function validateTitle(string $title): void
    {
        $length = mb_strlen(trim($title));

        if ($length === 0) {
            throw EventException::titleCannotBeEmpty();
        }

        if ($length > 100) {
            throw EventException::titleMaximumLength();
        }
    }

    private function validateDescription(?string $description): void
    {
        if ($description === null) {
            return;
        }

        $length = mb_strlen($description);

        if ($length > 65535) {
            throw EventException::descriptionMaximumLength();
        }
    }

    private function validateEndDateIsAfterStartDate(
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDate
    ): void {
        if ($endDate <= $startDate) {
            throw InvalidEventDateException::endDateBeforeStartDate();
        }
    }
}
