<?php

declare(strict_types=1);

namespace App\Domain\Event\Enum;

enum EventStatus: string
{
    case NEW = 'new';
    case PLANNED = 'planned';
    case ACTIVE = 'active';
    case FINISHED = 'finished';
    case CANCELLED = 'cancelled';
}
