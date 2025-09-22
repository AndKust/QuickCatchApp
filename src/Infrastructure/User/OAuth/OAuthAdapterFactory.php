<?php

declare(strict_types=1);

namespace App\Infrastructure\User\OAuth;

use App\Domain\User\Enum\AuthProvider;
use App\Domain\User\Exception\UnsupportedOAuthProviderException;

class OAuthAdapterFactory
{
    /** @var OAuthAdapterInterface[] */
    private array $adapters = [];

    /**
     * @param iterable<OAuthAdapterInterface> $adapters
     */
    public function __construct(iterable $adapters)
    {
        foreach ($adapters as $adapter) {
            $this->adapters[$adapter->getProviderName()->value] = $adapter;
        }
    }

    /**
     * @throws UnsupportedOAuthProviderException
     */
    public function getAdapter(AuthProvider $provider): OAuthAdapterInterface
    {
        return $this->adapters[$provider->value] ?? throw new UnsupportedOAuthProviderException($provider);
    }
}
