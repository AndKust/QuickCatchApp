<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\User;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Annotation\Route;

#[AsController]
class GetAuthProvidersController extends AbstractController
{
    public function __construct(
        private readonly ClientRegistry $clientRegistry
    ) {}

    #[Route(
        path: '/auth/providers',
        name: 'api_get_auth_providers',
        methods: ['GET']
    )]
    public function __invoke(): JsonResponse
    {
        $googleClient = $this->clientRegistry->getClient('google');

        $authUrl = $googleClient->getOAuth2Provider()->getAuthorizationUrl([
            'scope' => ['openid', 'profile', 'email']
        ]);

        return new JsonResponse([
            'providers' => [
                'google' => [
                    'name' => 'Google',
                    'auth_url' => $authUrl,
                    'callback_url' => $this->generateUrl('api_google_callback'),
                ]

            ]
        ]);
    }
}
