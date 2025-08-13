<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\BaseApiTestCase;
use Symfony\Component\Yaml\Yaml;

class EventTest extends BaseApiTestCase
{
    private function loadFixture(string $key): array
    {
        $fixtureData = Yaml::parseFile(__DIR__ . '/../Fixtures/event_data.yaml');
        
        return $fixtureData[$key] ?? [];
    }

    public function testCreateAndRetrieveEvent(): void
    {
        $client = static::createClient();

        $payload = $this->loadFixture('event_payload');
        $expectedResponse = $this->loadFixture('expected_response');

        $response = $client->request('POST', '/api/events', [
            'json' => $payload
        ]);

        $this->assertResponseStatusCodeSame(201);

        $data = $response->toArray();

        $this->assertArrayHasKey('id', $data);
        $this->assertArrayHasKey('@id', $data);
        $this->assertArrayHasKey('@type', $data);

        $this->assertJsonContains($expectedResponse);
    }

    private function loadCollectionFixture(string $key): array|int
    {
        $fixtureData = Yaml::parseFile(__DIR__ . '/../Fixtures/events_collection_data.yaml');

        return $fixtureData[$key] ?? [];
    }

    public function testGetAllEvents(): void
    {
        $client = static::createClient();

        $event1Payload = $this->loadCollectionFixture('event1_payload');
        $event2Payload = $this->loadCollectionFixture('event2_payload');
        $expectedCount = $this->loadCollectionFixture('expected_collection_count');

        $client->request('POST', '/api/events', ['json' => $event1Payload]);
        $this->assertResponseStatusCodeSame(201);

        $client->request('POST', '/api/events', ['json' => $event2Payload]);
        $this->assertResponseStatusCodeSame(201);


        $response = $client->request('GET', '/api/events');
        $this->assertResponseStatusCodeSame(200);

        $data = $response->toArray();

        $this->assertArrayHasKey('member', $data);
        $this->assertArrayHasKey('totalItems', $data);
        $this->assertCount($expectedCount, $data['member']);
        $this->assertEquals($expectedCount, $data['totalItems']);

        $firstEvent = $data['member'][0];
        $this->assertEquals($event1Payload['title'], $firstEvent['title']);
        $this->assertEquals($event1Payload['description'], $firstEvent['description']);
        $this->assertArrayHasKey('location', $firstEvent);

        $secondEvent = $data['member'][1];
        $this->assertEquals($event2Payload['title'], $secondEvent['title']);
        $this->assertEquals($event2Payload['description'], $secondEvent['description']);
        $this->assertArrayHasKey('location', $secondEvent);
    }

    private function loadSingleEventFixture(string $key): array
    {
        $fixtureData = Yaml::parseFile(__DIR__ . '/../Fixtures/single_event_data.yaml');
        
        return $fixtureData[$key] ?? [];
    }

    public function testGetSingleEvent(): void
    {
        $client = static::createClient();

        $eventPayload = $this->loadSingleEventFixture('test_event_payload');
        $expectedEvent = $this->loadSingleEventFixture('expected_single_event');

        $response = $client->request('POST', '/api/events', ['json' => $eventPayload]);
        $this->assertResponseStatusCodeSame(201);

        $createdEvent = $response->toArray();
        $this->assertArrayHasKey('uuid', $createdEvent);
        $eventUuid = $createdEvent['uuid'];

        $response = $client->request('GET', '/api/events/' . $eventUuid);
        $this->assertResponseStatusCodeSame(200);

        $data = $response->toArray();

        $this->assertArrayHasKey('@id', $data);
        $this->assertArrayHasKey('@type', $data);
        $this->assertEquals('Event', $data['@type']);

        $this->assertEquals($expectedEvent['title'], $data['title']);
        $this->assertEquals($expectedEvent['description'], $data['description']);
        $this->assertEquals($expectedEvent['status'], $data['status']);
        $this->assertEquals($expectedEvent['startDate'], $data['startDate']);
        $this->assertEquals($expectedEvent['endDate'], $data['endDate']);

        $this->assertArrayHasKey('location', $data);
        $location = $data['location'];
        $this->assertEquals($expectedEvent['location']['street'], $location['street']);
        $this->assertEquals($expectedEvent['location']['city'], $location['city']);
        $this->assertEquals($expectedEvent['location']['postalCode'], $location['postalCode']);
        $this->assertEquals($expectedEvent['location']['country'], $location['country']);

        // Verify UUID is returned
        $this->assertEquals($eventUuid, $data['uuid']);
    }
}
