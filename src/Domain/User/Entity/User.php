<?php

declare(strict_types=1);

namespace App\Domain\User\Entity;

use App\Domain\User\ValueObject\UserIdentity;
use Symfony\Component\Security\Core\User\UserInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class User implements UserInterface
{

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
        private ?int $id = null
    ) {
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
}
