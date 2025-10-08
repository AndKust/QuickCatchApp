<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\User;

use App\Application\User\Command\CreateUserCommand;
use App\Application\User\Query\GetUserDataFromProviderQuery;
use App\Application\User\Query\GetUserQuery;
use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\ValueObject\OAuthUserData;
use App\Domain\User\ValueObject\UserIdentity;
use App\Infrastructure\Messenger\MessageBus\CommandBus;
use App\Infrastructure\Messenger\QueryBus\QueryBus;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Annotation\Route;

#[AsController]
class GoogleCallbackController extends AbstractController
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly QueryBus $queryBus,
        private readonly JWTTokenManagerInterface $jwtManager,
        private readonly LoggerInterface $logger
    ) {
    }

    #[Route(
        path: '/connect/google',
        name: 'api_google_callback',
        methods: ['GET'])]
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $code = $request->query->get('code');
            if (!$code) {
                $error = $request->query->get('error');
                $errorDescription = $request->query->get('error_description');

                $this->logger->error('OAuth authorization failed', [
                    'error' => $error,
                    'error_description' => $errorDescription,
                    'query_params' => $request->query->all(),
                ]);

                return $this->json([
                    'success' => false,
                    'error' => 'Authorization code not received: '.($errorDescription ?: $error),
                ], Response::HTTP_BAD_REQUEST);
            }

            /** @var OAuthUserData $userData */
            $userData = $this->queryBus->query(new GetUserDataFromProviderQuery(AuthProvider::GOOGLE, $code));
            $user = $this->queryBus->query(new GetUserQuery($userData)) ?? $this->commandBus->dispatch(
                new CreateUserCommand(UserIdentity::fromGoogle($userData->providerId), $userData)
            );

            if (!$user) {
                $user = $this->queryBus->query(new GetUserQuery($userData));
            }

            $token = $this->jwtManager->create($user);

            return $this->json([
                'success' => true,
                'token' => $token,
                'token_type' => 'bearer',
            ]);
        } catch (\Exception $e ) {
            $this->logger->error('Authentication error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->json([
                'success' => false,
                'error' => 'Internal authentication error',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
