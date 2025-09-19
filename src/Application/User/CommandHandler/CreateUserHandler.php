<?php

declare(strict_types=1);

namespace App\Application\User\CommandHandler;

use App\Application\User\Command\CreateUserCommand;
use App\Domain\User\Service\OAuth\CreateUserService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class CreateUserHandler
{
    public function __construct(private CreateUserService $createUserService)
    {
    }

    public function __invoke(CreateUserCommand $command): void
    {
        $this->createUserService->createNewUser($command->userIdentity, $command->userData);
    }
}
