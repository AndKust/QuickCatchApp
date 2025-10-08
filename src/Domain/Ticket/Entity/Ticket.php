<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Domain\Event\Entity\Event;
use App\Domain\Ticket\DTO\CreateTicketInput;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\ValueObject\TicketPrice;
use App\Domain\User\Entity\User;
use App\Infrastructure\Api\Processor\CreateTicketProcessor;
use App\Infrastructure\Doctrine\Trait\UuidTrait;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiResource(
    operations: [
        new Get(),
        new Get(uriTemplate: '/ticket/{uuid}'),
        new GetCollection(uriTemplate: '/tickets'),
        new Post(
            uriTemplate: '/ticket',
            input: CreateTicketInput::class,
            processor: CreateTicketProcessor::class
        )
    ],
    normalizationContext: ['groups' => ['ticket:read']],
)]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Ticket
{
    use UuidTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[ApiProperty(identifier: false)]
    #[Groups(['ticket:read'])]
    private readonly ?int $id;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: Event::class, inversedBy: 'tickets')]
        #[ORM\JoinColumn(nullable: false)]
        #[Groups(['ticket:read'])]
        private readonly Event $event,

        #[ORM\Column(enumType: TicketType::class)]
        #[Groups(['ticket:read'])]
        private readonly TicketType $type,

        #[ORM\Embedded(class: TicketPrice::class)]
        #[Groups(['ticket:read'])]
        private readonly TicketPrice $ticketPrice,

        #[ORM\ManyToOne(targetEntity: User::class)]
        #[ORM\JoinColumn(nullable: false)]
        #[Groups(['ticket:read'])]
        private readonly User $user,
    )
    {
    }

    public function getEvent(): Event
    {
        return $this->event;
    }

    public function getType(): TicketType
    {
        return $this->type;
    }

    public function getTicketPrice(): TicketPrice
    {
        return $this->ticketPrice;
    }

    public function getUser(): User
    {
        return $this->user;
    }
}
