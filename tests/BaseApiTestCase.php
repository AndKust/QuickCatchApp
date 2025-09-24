<?php

declare(strict_types=1);

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use ApiPlatform\Symfony\Bundle\Test\Client;
use App\Domain\User\Entity\User;
use App\Domain\User\ValueObject\UserIdentity;
use App\Domain\User\Enum\AuthProvider;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Nelmio\Alice\Loader\NativeLoader;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;

abstract class BaseApiTestCase extends ApiTestCase
{
    protected EntityManagerInterface $em;

    protected function setUp(): void
    {
        parent::setUp();

        $this->em = static::getContainer()->get('doctrine')->getManager();

        $metadata = $this->em->getMetadataFactory()->getAllMetadata();

        if (!empty($metadata)) {
            $schemaTool = new SchemaTool($this->em);
            $schemaTool->dropSchema($metadata);
            $schemaTool->createSchema($metadata);
        }
    }

    protected function loadYamlFixture(string $fixturePath): array
    {
        $loader = new NativeLoader();
        $objectSet = $loader->loadFile(__DIR__ . $fixturePath);

        return $objectSet->getObjects();
    }

    protected function loadJsonFixture(string $fixturePath): string
    {
        return file_get_contents(__DIR__ . $fixturePath);
    }

    public function updateDataInJson(string $jsonContent, $data): string
    {
        return str_replace(array_keys($data), array_values($data), $jsonContent);
    }

    private function createTestUser(): User
    {
        $userIdentity = new UserIdentity(
            AuthProvider::GOOGLE,
            'test_user_123',
        );

        $user = new User(
            $userIdentity,
            'test@example.com',
            'Test',
            'User'
        );

        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }

    protected function getAuthenticatedClient(): Client
    {
        $user = $this->createTestUser();

        $jwtManager = static::getContainer()->get(JWTTokenManagerInterface::class);
        $token = $jwtManager->create($user);

        return static::createClient([], [
            'auth_bearer' => $token,
        ]);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->em->close();
        unset($this->em);
    }
}
