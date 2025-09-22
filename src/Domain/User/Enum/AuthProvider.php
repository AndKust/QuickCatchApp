<?php

declare(strict_types=1);

namespace App\Domain\User\Enum;

enum AuthProvider: string
{
    case GOOGLE = 'google';

    public function getDisplayName(): string
    {
        return match($this) {
            self::GOOGLE => 'Google'
        };
    }
}
