<?php

declare(strict_types=1);

namespace App\Tests\Api\Notification;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class NotificationApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAnAssignedVolunteerIsNotifiedAndMarksItRead(): void
    {
        $client = static::createClient();
        $network = self::network();
        $lea = self::accounts()->create('lea@adess.test', 'Léa');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        $project = $client->request('POST', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json(), 'json' => ['name' => 'Crues', 'description' => 'Saison']])->toArray();
        self::assertIsString($project['id']);
        $mission = $client->request('POST', "/api/v1/projects/{$project['id']}/missions", ['headers' => self::json(), 'json' => ['title' => 'Accueil', 'description' => 'Samedi', 'dueOn' => '2099-06-01']])->toArray();
        self::assertIsString($mission['id']);
        $client->request('POST', "/api/v1/missions/{$mission['id']}/assignments", ['headers' => self::json(), 'json' => ['accountId' => $lea]]);
        $coordinatorInbox = $client->request('GET', '/api/v1/me/notifications', ['headers' => self::json()])->toArray();
        self::assertSame(0, $coordinatorInbox['unread']);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $inbox = $client->request('GET', '/api/v1/me/notifications', ['headers' => self::json()])->toArray();
        self::assertSame(1, $inbox['unread']);
        self::assertIsArray($inbox['notifications']);
        self::assertIsArray($inbox['notifications'][0]);
        self::assertSame('mission_assigned', $inbox['notifications'][0]['type']);
        self::assertSame('Accueil', $inbox['notifications'][0]['subject']);
        $id = $inbox['notifications'][0]['id'];
        self::assertIsString($id);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $client->request('POST', "/api/v1/me/notifications/{$id}/read", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        self::assertSame(0, $client->request('POST', "/api/v1/me/notifications/{$id}/read", ['headers' => self::json()])->toArray()['unread']);
        self::assertResponseStatusCodeSame(200);
    }

    public function testAValidatedAccountIsWelcomed(): void
    {
        $client = static::createClient();
        $lea = self::accounts()->create('lea@adess.test', 'Léa', 'pending');
        self::signedInAs($client, 'admin@adess.test', platformAdmin: true);
        $client->request('POST', "/api/v1/accounts/{$lea}/review", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        self::assertResponseIsSuccessful();

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $inbox = $client->request('GET', '/api/v1/me/notifications', ['headers' => self::json()])->toArray();
        self::assertSame(1, $inbox['unread']);
        self::assertIsArray($inbox['notifications']);
        self::assertIsArray($inbox['notifications'][0]);
        self::assertSame('account_validated', $inbox['notifications'][0]['type']);
        self::assertSame(0, $client->request('POST', '/api/v1/me/notifications/read-all', ['headers' => self::json()])->toArray()['unread']);
    }
}
