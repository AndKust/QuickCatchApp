<?php

declare(strict_types=1);

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Nelmio\Alice\Loader\NativeLoader;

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


    protected function tearDown(): void
    {
        parent::tearDown();
        $this->em->close();
        unset($this->em);
    }
}
