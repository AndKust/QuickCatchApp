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

    private function prepareEvent(Client $client): string
    {
        $dates = [
            '{{startDate}}' => new DateTimeImmutable('+3 days')->format('c'),
            '{{endDate}}' => new DateTimeImmutable('+3 days +5 hours')->format('c')
        ];
        $payload = $this->updateDataInJson($this->loadJsonFixture('/Fixtures/Event/CreateEvent/createEvent.json'), $dates);

        $eventResponse = $client->request('POST', '/api/events', [
            'json' => json_decode($payload)
        ]);

        $data = $eventResponse->toArray();

        return $data['uuid'];
    }
}
