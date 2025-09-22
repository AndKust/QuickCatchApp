<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObject;

use App\Domain\User\Enum\AuthProvider;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
readonly class UserIdentity
{
    public function __construct(
        #[ORM\Column(name: 'auth_provider')]
        private AuthProvider $provider,

        #[ORM\Column(name: 'user_id')]
        private string $userId
    ) {
    }

    public static function fromGoogle(string $googleId): self
    {
        return new self(AuthProvider::GOOGLE, $googleId);
    }

    public function getProvider(): AuthProvider
    {
        return $this->provider;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    public function toUniqueString(): string
    {
        return "{$this->provider->value}:{$this->userId}";
    }
}
