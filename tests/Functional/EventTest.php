<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Domain\Event\Entity\Event;
use App\Tests\BaseApiTestCase;
use DateTimeImmutable;

class EventTest extends BaseApiTestCase
{

    public function testCreateAndRetrieveEvent(): void
    {
        $client = $this->getAuthenticatedClient();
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
            ],
            'basicPrice' => [
                'amount' => $expectedResponseObject->getBasicPrice()->getAmount(),
                'currency' => $expectedResponseObject->getBasicPrice()->getCurrency()
            ]
        ];
        
        $this->assertJsonContains($expectedResponseArray);
    }

    public function testGetAllEvents(): void
    {
        $client = $this->getAuthenticatedClient();
        $expectedCount = 2;

        $expectedResponse = $this->loadYamlFixture('/Fixtures/Event/GetAllEvents/expectedCreatedEvents.yaml');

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

        $firstEventResponse = $client->request('POST', '/api/events', ['json' => $eventFirstPayload]);
        $this->assertResponseStatusCodeSame(201);
        $createdFirstEvent = $firstEventResponse->toArray();
        $this->assertArrayHasKey('uuid', $createdFirstEvent);
        $firstEventUuid = $createdFirstEvent['uuid'];

        $secondEventResponse = $client->request('POST', '/api/events', ['json' => $eventSecondPayload]);
        $this->assertResponseStatusCodeSame(201);
        $createdSecondEvent = $secondEventResponse->toArray();
        $this->assertArrayHasKey('uuid', $createdSecondEvent);
        $secondEventUuid = $createdSecondEvent['uuid'];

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

        /** @var Event $expectedFirstEvent */
        $expectedFirstEvent = $expectedResponse['first_event'];
        $firstEvent = $data['member'][0];
        $this->assertArrayHasKey('id', $firstEvent);
        $this->assertArrayHasKey('@id', $firstEvent);
        $this->assertArrayHasKey('@type', $firstEvent);
        $this->assertEquals('Event', $firstEvent['@type']);

        $this->assertEquals($expectedFirstEvent->getTitle(), $firstEvent['title']);
        $this->assertEquals($expectedFirstEvent->getDescription(), $firstEvent['description']);
        $this->assertEquals($expectedFirstEvent->getStatus()->value, $firstEvent['status']);
        $this->assertEquals($expectedFirstEvent->getStartDate()->format('c'), $firstEvent['startDate']);
        $this->assertEquals($expectedFirstEvent->getEndDate()->format('c'), $firstEvent['endDate']);
        $this->assertEquals($expectedFirstEvent->getBasicPrice()->getAmount(), $firstEvent['basicPrice']['amount']);
        $this->assertEquals($expectedFirstEvent->getBasicPrice()->getCurrency(), $firstEvent['basicPrice']['currency']);

        $this->assertArrayHasKey('location', $firstEvent);
        $firstEventLocation = $firstEvent['location'];
        $this->assertEquals($expectedFirstEvent->getLocation()->getStreet(), $firstEventLocation['street']);
        $this->assertEquals($expectedFirstEvent->getLocation()->getCity(), $firstEventLocation['city']);
        $this->assertEquals($expectedFirstEvent->getLocation()->getPostalCode(), $firstEventLocation['postalCode']);
        $this->assertEquals($expectedFirstEvent->getLocation()->getCountry(), $firstEventLocation['country']);
        $this->assertEquals($firstEventUuid, $firstEvent['uuid']);

        /** @var Event $expectedSecondEvent */
        $expectedSecondEvent = $expectedResponse['second_event'];
        $secondEvent = $data['member'][1];
        $this->assertArrayHasKey('id', $secondEvent);
        $this->assertArrayHasKey('@id', $secondEvent);
        $this->assertArrayHasKey('@type', $secondEvent);
        $this->assertEquals('Event', $secondEvent['@type']);
        $this->assertEquals($eventSecondPayload['title'], $secondEvent['title']);
        $this->assertEquals($eventSecondPayload['description'], $secondEvent['description']);
        $this->assertEquals($expectedSecondEvent->getStatus()->value, $secondEvent['status']);
        $this->assertEquals($expectedSecondEvent->getStartDate()->format('c'), $secondEvent['startDate']);
        $this->assertEquals($expectedSecondEvent->getEndDate()->format('c'), $secondEvent['endDate']);
        $this->assertEquals($expectedSecondEvent->getBasicPrice()->getAmount(), $secondEvent['basicPrice']['amount']);
        $this->assertEquals($expectedSecondEvent->getBasicPrice()->getCurrency(), $secondEvent['basicPrice']['currency']);

        $this->assertArrayHasKey('location', $secondEvent);
        $secondEventLocation = $secondEvent['location'];
        $this->assertEquals($expectedSecondEvent->getLocation()->getStreet(), $secondEventLocation['street']);
        $this->assertEquals($expectedSecondEvent->getLocation()->getCity(), $secondEventLocation['city']);
        $this->assertEquals($expectedSecondEvent->getLocation()->getPostalCode(), $secondEventLocation['postalCode']);
        $this->assertEquals($expectedSecondEvent->getLocation()->getCountry(), $secondEventLocation['country']);
        $this->assertEquals($secondEventUuid, $secondEvent['uuid']);
    }
    public function testGetSingleEvent(): void
    {
        $client = $this->getAuthenticatedClient();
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

        /** @var Event $expectedEventObject */
        $expectedEventObject = $expectedResponse['expected_event'];

        $this->assertEquals($expectedEventObject->getTitle(), $data['title']);
        $this->assertEquals($expectedEventObject->getDescription(), $data['description']);
        $this->assertEquals($expectedEventObject->getStatus()->value, $data['status']);
        $this->assertEquals($expectedEventObject->getStartDate()->format('c'), $data['startDate']);
        $this->assertEquals($expectedEventObject->getEndDate()->format('c'), $data['endDate']);
        $this->assertEquals($expectedEventObject->getBasicPrice()->getAmount(), $data['basicPrice']['amount']);
        $this->assertEquals($expectedEventObject->getBasicPrice()->getCurrency(), $data['basicPrice']['currency']);

        $this->assertArrayHasKey('location', $data);
        $location = $data['location'];
        $this->assertEquals($expectedEventObject->getLocation()->getStreet(), $location['street']);
        $this->assertEquals($expectedEventObject->getLocation()->getCity(), $location['city']);
        $this->assertEquals($expectedEventObject->getLocation()->getPostalCode(), $location['postalCode']);
        $this->assertEquals($expectedEventObject->getLocation()->getCountry(), $location['country']);

        $this->assertEquals($eventUuid, $data['uuid']);
    }
}
