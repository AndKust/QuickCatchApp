<?php

declare(strict_types=1);

namespace App\Domain\Ticket\Entity;

use ApiPlatform\Metadata\ApiProperty;
use App\Domain\Event\Entity\Event;
use App\Domain\Shared\UuidTrait;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\ValueObject\TicketPrice;
use App\Domain\User\Entity\User;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity]
class Ticket
{
    use UuidTrait;

    public function __construct(
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column(type: 'integer')]
        #[ApiProperty(identifier: false)]
        #[Groups(['ticket:read'])]
        private readonly ?int $id,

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
