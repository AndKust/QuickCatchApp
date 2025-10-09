<?php

namespace App\Infrastructure\Api\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Domain\Event\DTO\CreateEventInput;
use App\Domain\Event\Entity\Event;
use App\Domain\Event\Enum\EventStatus;
use App\Domain\Event\ValueObject\EventBasicPrice;
use App\Domain\Event\ValueObject\EventLocation;
use App\Domain\Ticket\Enum\PricingStrategyType;
use Doctrine\ORM\EntityManagerInterface;

final readonly class CreateEventProcessor implements ProcessorInterface
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Event
    {

        /** @var CreateEventInput $data */
        $event = new Event(
            $data->title,
            $data->startDate,
            $data->endDate,
            new EventLocation($data->location->street, $data->location->city, $data->location->postalCode, $data->location->country),
            EventStatus::tryFrom($data->status),
            $data->description,
            new EventBasicPrice($data->basicPrice, 'EUR'),
            PricingStrategyType::tryFrom($data->calculationStrategy)
        );

        $this->entityManager->persist($event);
        $this->entityManager->flush();

        return $event;
    }
}
