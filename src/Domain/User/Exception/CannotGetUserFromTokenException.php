<?php

declare(strict_types=1);

namespace App\Domain\Event\Exception;

final class CannotGetUserFromTokenException extends \Exception
{
    protected $message = 'Cannot get user from token';
}
