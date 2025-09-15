<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\BaseApiTestCase;
use DateTimeImmutable;

class EventTest extends BaseApiTestCase
{

    public function testCreateAndRetrieveEvent(): void
    {
        $client = static::createClient();
        $expectedResponse = $this->loadYamlFixture('/Fixtures/Event/CreateEvent/CreatedEvent.yaml');
        $dates = [
                '{{startDate}}' => (new DateTimeImmutable('+3 days'))->format('c'),
                '{{endDate}}' => (new DateTimeImmutable('+3 days +5 hours'))->format('c')
            ];
        $payload = $this->updateDataInJson($this->loadJsonFixture('/Fixtures/Event/CreateEvent/createEvent.json'), $dates);

        $response = $client->request('POST', '/api/events', [
            'json' => json_decode($payload)
        ]);

        $data = $response->toArray();
        $this->assertResponseStatusCodeSame(201);
        $this->assertArrayHasKey('id', $data);
        $this->assertArrayHasKey('@id', $data);
        $this->assertArrayHasKey('@type', $data);

        $expectedResponseObject = $expectedResponse['event'];
        $expectedResponseArray = [
            'title' => $expectedResponseObject->getTitle(),
            'startDate' => $expectedResponseObject->getStartDate()->format('c'),
            'endDate' => $expectedResponseObject->getEndDate()->format('c'),
            'status' => $expectedResponseObject->getStatus()->value,
            'description' => $expectedResponseObject->getDescription(),
            'location' => [
                'street' => $expectedResponseObject->getLocation()->getStreet(),
                'city' => $expectedResponseObject->getLocation()->getCity(),
                'postalCode' => $expectedResponseObject->getLocation()->getPostalCode(),
                'country' => $expectedResponseObject->getLocation()->getCountry()
            ]
        ];
        
        $this->assertJsonContains($expectedResponseArray);
    }

    public function testGetAllEvents(): void
    {
        $client = static::createClient();
        $expectedCount = 2;

        $datesFirstEvent = [
            '{{startDate1}}' => (new DateTimeImmutable('+1 day'))->format('c'),
            '{{endDate1}}' => (new DateTimeImmutable('+1 day +2 hours'))->format('c')
        ];
        $datesSecondEvent = [
            '{{startDate2}}' => (new DateTimeImmutable('+2 days'))->format('c'),
            '{{endDate2}}' => (new DateTimeImmutable('+2 days +3 hours'))->format('c')
        ];

        $eventFirstPayload = json_decode($this->updateDataInJson($this->loadJsonFixture('/Fixtures/Event/getAllEvents/FirstEventPayload.json'), $datesFirstEvent), true);
        $eventSecondPayload = json_decode($this->updateDataInJson($this->loadJsonFixture('/Fixtures/Event/getAllEvents/SecondEventPayload.json'), $datesSecondEvent), true);

        $client->request('POST', '/api/events', ['json' => $eventFirstPayload]);
        $this->assertResponseStatusCodeSame(201);

        $client->request('POST', '/api/events', ['json' => $eventSecondPayload]);
        $this->assertResponseStatusCodeSame(201);

        $response = $client->request('GET', '/api/events');
        $this->assertResponseStatusCodeSame(200);

        $data = $response->toArray();

        $this->assertArrayHasKey('@context', $data);
        $this->assertArrayHasKey('@id', $data);
        $this->assertArrayHasKey('@type', $data);
        $this->assertEquals('Collection', $data['@type']);
        $this->assertArrayHasKey('member', $data);
        $this->assertArrayHasKey('totalItems', $data);
        $this->assertCount($expectedCount, $data['member']);
        $this->assertEquals($expectedCount, $data['totalItems']);

        $firstEvent = $data['member'][0];
        $this->assertArrayHasKey('id', $firstEvent);
        $this->assertArrayHasKey('@id', $firstEvent);
        $this->assertArrayHasKey('@type', $firstEvent);
        $this->assertEquals('Event', $firstEvent['@type']);
        $this->assertEquals($eventFirstPayload['title'], $firstEvent['title']);
        $this->assertEquals($eventFirstPayload['description'], $firstEvent['description']);
        $this->assertArrayHasKey('location', $firstEvent);

        $secondEvent = $data['member'][1];
        $this->assertArrayHasKey('id', $secondEvent);
        $this->assertArrayHasKey('@id', $secondEvent);
        $this->assertArrayHasKey('@type', $secondEvent);
        $this->assertEquals('Event', $secondEvent['@type']);
        $this->assertEquals($eventSecondPayload['title'], $secondEvent['title']);
        $this->assertEquals($eventSecondPayload['description'], $secondEvent['description']);
        $this->assertArrayHasKey('location', $secondEvent);
    }
    public function testGetSingleEvent(): void
    {
        $client = static::createClient();

        $expectedResponse = $this->loadYamlFixture('/Fixtures/Event/GetSingleEvent/expectedSingleEvent.yaml');
        $dates = [
            '{{startDateSingle}}' => (new DateTimeImmutable('+5 days'))->format('c'),
            '{{endDateSingle}}' => (new DateTimeImmutable('+5 days +3 hours'))->format('c')
        ];
        $eventPayload = json_decode($this->updateDataInJson($this->loadJsonFixture('/Fixtures/Event/GetSingleEvent/testEventPayload.json'), $dates), true);

        $response = $client->request('POST', '/api/events', ['json' => $eventPayload]);
        $this->assertResponseStatusCodeSame(201);

        $createdEvent = $response->toArray();
        $this->assertArrayHasKey('uuid', $createdEvent);
        $eventUuid = $createdEvent['uuid'];

        $response = $client->request('GET', '/api/events/' . $eventUuid);
        $this->assertResponseStatusCodeSame(200);

        $data = $response->toArray();

        $this->assertArrayHasKey('id', $data);
        $this->assertArrayHasKey('@id', $data);
        $this->assertArrayHasKey('@type', $data);
        $this->assertEquals('Event', $data['@type']);

        $expectedEventObject = $expectedResponse['expected_event'];
        $this->assertEquals($expectedEventObject->getTitle(), $data['title']);
        $this->assertEquals($expectedEventObject->getDescription(), $data['description']);
        $this->assertEquals($expectedEventObject->getStatus()->value, $data['status']);
        $this->assertEquals($expectedEventObject->getStartDate()->format('c'), $data['startDate']);
        $this->assertEquals($expectedEventObject->getEndDate()->format('c'), $data['endDate']);

        $this->assertArrayHasKey('location', $data);
        $location = $data['location'];
        $this->assertEquals($expectedEventObject->getLocation()->getStreet(), $location['street']);
        $this->assertEquals($expectedEventObject->getLocation()->getCity(), $location['city']);
        $this->assertEquals($expectedEventObject->getLocation()->getPostalCode(), $location['postalCode']);
        $this->assertEquals($expectedEventObject->getLocation()->getCountry(), $location['country']);

        $this->assertEquals($eventUuid, $data['uuid']);
    }
}
