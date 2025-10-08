<?php

declare(strict_types=1);

namespace App\Domain\Event\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Shared\UuidTrait;
use App\Domain\Event\DTO\CreateEventInput;
use App\Domain\Event\Enum\EventStatus;
use App\Domain\Ticket\Entity\Ticket;
use App\Domain\Ticket\Enum\PricingStrategyType;
use App\Domain\Ticket\Service\PricingStrategy\PricingStrategyInterface;
use App\UI\Api\State\CreateEventProcessor;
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
        )
    ],
    normalizationContext: ['groups' => ['event:read']],
//    denormalizationContext: ['groups' => ['event:write']]
)]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Event
{
    use UuidTrait;
//    private ArrayCollection $ticketTypes;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[ApiProperty(identifier: false)]
    #[Groups(['event:read'])]
    private ?int $id;

    #[ORM\Column(type: 'string', length: 100)]
//    #[Groups(['event:read', 'event:write'])]
    #[Groups(['event:read'])]
    private readonly string $title;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups(['event:read'])]
    private readonly \DateTimeImmutable $startDate;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups(['event:read'])]
    private readonly \DateTimeImmutable $endDate;

    #[ORM\Embedded(class: EventLocation::class)]
    #[Groups(['event:read'])]
    private readonly EventLocation $location;

    #[ORM\Column(enumType: EventStatus::class)]
    #[Groups(['event:read'])]
    private readonly EventStatus $status;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['event:read'])]
    private readonly ?string $description;

    #[ORM\Embedded(class: EventBasicPrice::class)]
    #[Groups(['event:read'])]
    private readonly EventBasicPrice $basicPrice;

    #[ORM\Column(nullable: false, enumType: PricingStrategyType::class)]
    #[Groups(['event:read'])]
    private readonly PricingStrategyType $calculationStrategy;

    #[ORM\OneToMany(targetEntity: Ticket::class, mappedBy: 'event')]
    private Collection $tickets;

    public function __construct($title, $startDate, $endDate, EventLocation $location, EventStatus $status, ?string $description, EventBasicPrice $basicPrice, PricingStrategyType $calculationStrategy)
    {
        $this->title = $title;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->location = $location;
        $this->status = $status;
        $this->description = $description;
        $this->basicPrice = $basicPrice;
        $this->tickets = new ArrayCollection();
        $this->calculationStrategy = $calculationStrategy;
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

    public function getCalculationStrategy(): PricingStrategyInterface
    {
        return $this->calculationStrategy->getStrategy();
    }

    public function getTickets(): Collection
    {
        return $this->tickets;
    }
}
