<?php

namespace App\Infrastructure\Api\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\Event\Command\CreateEventCommand;
use App\Domain\Event\DTO\CreateEventInput;
use App\Domain\Event\Enum\EventStatus;
use App\Domain\Event\Exception\EventBasicPriceException;
use App\Domain\Event\Exception\EventLocationException;
use App\Domain\Event\Exception\InvalidEventStatusException;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Event\ValueObject\EventLocation;
use App\Domain\Ticket\Enum\PricingStrategyType;
use App\Domain\Ticket\Exception\InvalidPricingStrategyException;
use App\Infrastructure\Messenger\MessageBus\CommandBus;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class CreateEventProcessor implements ProcessorInterface
{
    public function __construct(private CommandBus $commandBus)
    {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): JsonResponse
    {
        try {
            /** @var CreateEventInput $data */
            $eventStatus = EventStatus::tryFrom($data->status) ?? throw InvalidEventStatusException::invalidEventStatus($data->status);
            $pricingStrategy = PricingStrategyType::tryFrom($data->calculationStrategy) ?? throw InvalidPricingStrategyException::invalidPricingStrategy($data->calculationStrategy);

            $this->commandBus->dispatch(
                new CreateEventCommand(
                    $data->title,
                    $data->startDate,
                    $data->endDate,
                    new EventLocation($data->location->street, $data->location->city, $data->location->postalCode, $data->location->country),
                    $eventStatus,
                    $data->description,
                    new EventBasicPrice($data->basicPrice, 'EUR'),
                    $pricingStrategy,
                )
            );

            return new JsonResponse(null, Response::HTTP_CREATED);

        } catch (EventLocationException | EventBasicPriceException | InvalidEventStatusException | InvalidPricingStrategyException $exception) {
            return new JsonResponse(
                ['error' => $exception->getMessage()],
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}
