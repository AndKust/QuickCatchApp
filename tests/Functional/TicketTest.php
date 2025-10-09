<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use ApiPlatform\Symfony\Bundle\Test\Client;
use App\Tests\BaseApiTestCase;
use DateTimeImmutable;

class TicketTest extends BaseApiTestCase
{
    public function testCreateTicket(): void
    {
        $client = $this->getAuthenticatedClient();
        $payloadData = [
            '{{eventUuid}}' => $this->prepareEvent($client)
        ];

        $payload = $this->updateDataInJson($this->loadJsonFixture('/Fixtures/Ticket/CreateTicket/createTicket.json'), $payloadData);
        $response = $client->request('POST', '/api/ticket', [
            'json' => json_decode($payload)
        ]);

        $this->assertJsonEquals('{}', $response->getContent());
        $this->assertResponseStatusCodeSame(202);
    }

    public function testCreateTicketReturnsNotFoundWhenEventDoesNotExist(): void
    {
        $client = $this->getAuthenticatedClient();
        $nonExistentEventUuid = 'a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a11';

        $payloadData = [
            '{{eventUuid}}' => $nonExistentEventUuid
        ];

        $payload = $this->updateDataInJson($this->loadJsonFixture('/Fixtures/Ticket/CreateTicket/createTicket.json'), $payloadData);

        $client->request('POST', '/api/ticket', [
            'json' => json_decode($payload)
        ]);

        $this->assertResponseStatusCodeSame(404);
        $this->assertJsonContains([
            'error' => sprintf('Event with UUID "%s" not found.', $nonExistentEventUuid)
        ]);
    }

    public function testCreateTicketReturnsBadRequestWhenTicketTypeIsInvalid(): void
    {
        $client = $this->getAuthenticatedClient();
        $eventUuid = $this->prepareEvent($client);
        $invalidTicketType = 'invalid_type';

        $payloadData = [
            '{{eventUuid}}' => $eventUuid,
            '{{invalidType}}' => $invalidTicketType,
        ];

        $payload = $this->updateDataInJson($this->loadJsonFixture('/Fixtures/Ticket/CreateTicket/invalidTicketType.json'), $payloadData);

        $client->request('POST', '/api/ticket', [
            'json' => json_decode($payload)
        ]);

        $this->assertResponseStatusCodeSame(400);
        $this->assertJsonContains([
            'error' => sprintf("Ticket type equal to = '%s' is not supported", $invalidTicketType)
        ]);
    }

    private function prepareEvent(Client $client): string
    {
        $dates = [
            '{{startDate}}' => new DateTimeImmutable('+3 days')->format('c'),
            '{{endDate}}' => new DateTimeImmutable('+3 days +5 hours')->format('c')
        ];
        $payload = $this->updateDataInJson($this->loadJsonFixture('/Fixtures/Event/CreateEvent/createEvent.json'), $dates);
        $payloadArray = json_decode($payload, true);

        $client->request('POST', '/api/events', [
            'json' => $payloadArray
        ]);

        $allEventsResponse = $client->request('GET', '/api/events');
        $allEvents = $allEventsResponse->toArray();
        $event = $allEvents['member'][0];

        return $event['uuid'];
    }
}
