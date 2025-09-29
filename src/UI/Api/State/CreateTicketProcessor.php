<?php

namespace App\UI\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\Ticket\Command\CreateTicketCommand;
use App\Domain\Ticket\Enum\TicketType;
use App\Domain\Ticket\Exception\InvalidTicketTypeException;
use App\Domain\User\Entity\User;
use App\Shared\Infrastructure\MessageBus\CommandBus;
use Exception;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

final readonly class CreateTicketProcessor implements ProcessorInterface
{
    public function __construct(
        private CommandBus $commandBus,
        private TokenStorageInterface $tokenStorage
    ) {
    }


    /**
     * @throws InvalidTicketTypeException
     * @throws ExceptionInterface
     * @throws Exception
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): JsonResponse
    {
        $token = $this->tokenStorage->getToken();
        $user = $token?->getUser();

        if (!($user instanceof User)) {
            throw new Exception('Cannot get user from token');
        }
        $this->commandBus->dispatch(new CreateTicketCommand(
            $user->getId(),
            $data->eventUuid,
            TicketType::tryFrom($data->ticketType) ?? throw new InvalidTicketTypeException($data->ticketType),
        ));

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
