<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\User;

use App\Application\User\Query\GetUserTokenQuery;
use App\Infrastructure\Messenger\QueryBus\QueryBus;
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
        private readonly QueryBus $queryBus,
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

            $token = $this->queryBus->query(new GetUserTokenQuery($code));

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
