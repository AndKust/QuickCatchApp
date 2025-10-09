<?php

namespace App\Infrastructure\Api\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\Ticket\Command\CreateTicketCommand;
use App\Domain\Event\Exception\EventNotFoundException;
use App\Domain\Event\Repository\EventRepository;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Exception\InvalidTicketTypeException;
use App\Domain\User\Entity\User;
use App\Infrastructure\Messenger\MessageBus\CommandBus;
use Exception;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

final readonly class CreateTicketProcessor implements ProcessorInterface
{
    public function __construct(
        private CommandBus $commandBus,
        private TokenStorageInterface $tokenStorage,
        private EventRepository $eventRepository,
    ) {
    }


    /**
     * @throws InvalidTicketTypeException
     * @throws ExceptionInterface
     * @throws Exception
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): JsonResponse
    {
        try {
            $token = $this->tokenStorage->getToken();
            /** @var User $user */
            $user = $token?->getUser();

            $event = $this->eventRepository->findOneByUuid($data->eventUuid);
            if (!$event) {
                throw EventNotFoundException::withUuid($data->eventUuid);
            }

            $ticketType = TicketType::tryFrom($data->ticketType) ?? throw InvalidTicketTypeException::invalidTicketType($data->ticketType);

            $this->commandBus->dispatch(
                new CreateTicketCommand(
                    $user->getId(),
                    $data->eventUuid,
                    $ticketType,
                )
            );

            return new JsonResponse(null, Response::HTTP_ACCEPTED);

        } catch (EventNotFoundException $exception) {
            return new JsonResponse(
                ['error' => $exception->getMessage()],
                Response::HTTP_NOT_FOUND
            );
        } catch (InvalidTicketTypeException $exception)
        {
            return new JsonResponse(
                ['error' => $exception->getMessage()],
                Response::HTTP_BAD_REQUEST
            );
        }
    }
}
