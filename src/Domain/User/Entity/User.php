<?php

declare(strict_types=1);

namespace App\Domain\User\Entity;

use App\Domain\User\ValueObject\UserIdentity;
use App\Domain\Ticket\Entity\Ticket;
use Symfony\Component\Security\Core\User\UserInterface;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity]
class User implements UserInterface
{
    #[ORM\OneToMany(targetEntity: Ticket::class, mappedBy: 'user')]
    private Collection $tickets;

    public function __construct(
        #[ORM\Embedded(class: UserIdentity::class, columnPrefix: false)]
        private readonly UserIdentity $userIdentity,

        #[ORM\Column(type: 'string', length: 80, unique: true)]
        private readonly string $email,

        #[ORM\Column(type: 'string', length: 80)]
        private readonly string $firstName,

        #[ORM\Column(type: 'string', length: 80)]
        private readonly string $lastName,

        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column(type: 'integer')]
        #[Groups(['ticket:read'])]
        private ?int $id = null
    ) {
        $this->tickets = new ArrayCollection();
    }

    public function getLoginProvider(): string
    {
        return $this->userIdentity->getProvider()->getDisplayName();
    }

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void
    {
        // TODO: Implement eraseCredentials() method.
    }

    public function getUserIdentifier(): string
    {
       return $this->userIdentity->toUniqueString();
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getTickets(): Collection
    {
        return $this->tickets;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function addTicket(Ticket $ticket): void
    {
        if (!$this->tickets->contains($ticket)) {
            $this->tickets->add($ticket);
        }
    }

//    public function removeTicket(Ticket $ticket): void
//    {
//        $this->tickets->removeElement($ticket);
//    }
}
