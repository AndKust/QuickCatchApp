<?php

declare(strict_types=1);

namespace App\Infrastructure\Doctrine\Trait;

use ApiPlatform\Metadata\ApiProperty;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Serializer\Attribute\Groups;

trait UuidTrait
{
    #[ORM\Column(type: 'uuid', unique: true)]
    #[ApiProperty(identifier: true)]
    #[Groups(['event:read', 'ticket:read'])]
    private string $uuid;

    #[ORM\PrePersist]
    public function initializeUuid(): void
    {
        if (!isset($this->uuid)) {
            $this->uuid = Uuid::uuid4()->toString();
        }
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }
}
