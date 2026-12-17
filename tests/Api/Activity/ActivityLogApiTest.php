<?php

declare(strict_types=1);

namespace App\Tests\Api\Activity;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class ActivityLogApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAValidatedContributionIsLoggedAndCounted(): void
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

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $contribution = $client->request('POST', "/api/v1/missions/{$mission['id']}/contributions", ['headers' => self::json(), 'json' => ['minutes' => 90, 'description' => 'Accueil']])->toArray();
        self::assertIsString($contribution['id']);
        $client->request('POST', '/api/v1/me/activity-log/entries', ['headers' => self::json(), 'json' => ['day' => '2026-11-30', 'title' => 'Formation PSC1', 'minutes' => 420]]);
        self::assertResponseStatusCodeSame(201);
        $client->request('POST', '/api/v1/me/activity-log/entries', ['headers' => self::json(), 'json' => ['day' => 'hier', 'title' => 'X']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $client->request('POST', "/api/v1/contributions/{$contribution['id']}/review", ['headers' => self::json(), 'json' => ['decision' => 'validate']]);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $log = $client->request('GET', '/api/v1/me/activity-log', ['headers' => self::json()])->toArray();
        self::assertSame(90, $log['validatedMinutes']);
        self::assertIsArray($log['entries']);
        self::assertCount(2, $log['entries']);
    }

    public function testTheLogIsPrivate(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/v1/me/activity-log', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(401);
    }
}
