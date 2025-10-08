<?php

declare(strict_types=1);

namespace App\Domain\User\Exception;

final class CannotGetUserFromTokenException extends \Exception
{
    protected $message = 'Cannot get user from token';
}
