<?php

declare(strict_types=1);

namespace App\Application\Event\CommandHandler;

use App\Application\Event\Command\CreateEventCommand;
use App\Domain\Event\Service\CreateEventService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class CreateEventCommandHandler
{
    public function __construct(private CreateEventService $createEventService)
    {
    }

    public function __invoke(CreateEventCommand $command): void
    {
        $this->createEventService->createEvent(
            $command->title,
            $command->startDate,
            $command->endDate,
            $command->eventLocation,
            $command->eventStatus,
            $command->description,
            $command->eventBasicPrice,
            $command->pricingStrategyType
        );
    }
}
