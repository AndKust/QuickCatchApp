<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObject;

use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\Exception\InvalidOAuthUserDataException;

readonly class OAuthUserData
{
    /**
     * @throws InvalidOAuthUserDataException
     */
    public function __construct(
        public string $providerId,
        public string $email,
        public string $firstName,
        public string $lastName,
        public AuthProvider $provider
    )
    {
        $this->validate();
    }

    /**
     * @throws InvalidOAuthUserDataException
     */
    private function validate(): void
    {
        if (empty($this->providerId)) {
            throw InvalidOAuthUserDataException::emptyProviderId($this->provider);
        }

        if (empty($this->email)) {
            throw InvalidOAuthUserDataException::emptyEmail($this->provider);
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw InvalidOAuthUserDataException::invalidEmail($this->email, $this->provider);
        }

        if (empty($this->firstName)) {
            throw InvalidOAuthUserDataException::emptyFirstName($this->provider);
        }

//        if (empty($this->lastName)) {
//            throw InvalidOAuthUserDataException::emptyLastName($this->provider);
//        }
    }
}
