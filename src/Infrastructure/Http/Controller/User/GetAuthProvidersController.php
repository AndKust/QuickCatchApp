<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\User;

use App\Application\User\Query\GetGoogleAuthUrlQuery;
use App\Infrastructure\Messenger\QueryBus\QueryBus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Annotation\Route;

#[AsController]
class GetAuthProvidersController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus,
    ) {}

    #[Route(
        path: '/auth/providers',
        name: 'api_get_auth_providers',
        methods: ['GET']
    )]
    public function __invoke(): JsonResponse
    {
        return new JsonResponse([
            'providers' => [
                'google' => [
                    'name' => 'Google',
                    'auth_url' =>  $this->queryBus->query(new GetGoogleAuthUrlQuery()),
                    'callback_url' => $this->generateUrl('api_google_callback'),
                ]
            ]
        ]);
    }
}
