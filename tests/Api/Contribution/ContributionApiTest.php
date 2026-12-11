<?php

declare(strict_types=1);

namespace App\Tests\Api\Contribution;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class ContributionApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAnAssignedVolunteerDeclaresAndACoordinatorValidates(): void
    {
        $client = static::createClient();
        $network = self::network();
        $lea = self::accounts()->create('lea@adess.test', 'Léa');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        self::accounts()->create('marc@adess.test', 'Marc');
        self::habilitations()->grant('marc@adess.test', $network['france'], 'member');
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        $project = $client->request('POST', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json(), 'json' => ['name' => 'Crues', 'description' => 'Saison']])->toArray();
        self::assertIsString($project['id']);
        $mission = $client->request('POST', "/api/v1/projects/{$project['id']}/missions", ['headers' => self::json(), 'json' => ['title' => 'Accueil', 'description' => 'Samedi', 'dueOn' => '2099-06-01']])->toArray();
        self::assertIsString($mission['id']);
        $client->request('POST', "/api/v1/missions/{$mission['id']}/assignments", ['headers' => self::json(), 'json' => ['accountId' => $lea]]);

        $client->loginUser(self::accounts()->securityUser('marc@adess.test'));
        $client->request('POST', "/api/v1/missions/{$mission['id']}/contributions", ['headers' => self::json(), 'json' => ['minutes' => 60, 'description' => 'Pas affecté']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $declared = $client->request('POST', "/api/v1/missions/{$mission['id']}/contributions", ['headers' => self::json(), 'json' => ['minutes' => 150, 'description' => 'Accueil du public']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame('declared', $declared['status']);
        self::assertIsString($declared['id']);
        $client->request('POST', "/api/v1/missions/{$mission['id']}/contributions", ['headers' => self::json(), 'json' => ['minutes' => 0, 'description' => 'Rien']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "/api/v1/contributions/{$declared['id']}/review", ['headers' => self::json(), 'json' => ['decision' => 'validate']]);
        self::assertResponseStatusCodeSame(403);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        self::assertCount(1, $client->request('GET', "/api/v1/structures/{$network['france']}/contributions", ['headers' => self::json()])->toArray());
        $validated = $client->request('POST', "/api/v1/contributions/{$declared['id']}/review", ['headers' => self::json(), 'json' => ['decision' => 'validate']])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame('validated', $validated['status']);
        $client->request('POST', "/api/v1/contributions/{$declared['id']}/review", ['headers' => self::json(), 'json' => ['decision' => 'reject']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/contributions/0193a5a0-0000-7000-8000-000000000000/review', ['headers' => self::json(), 'json' => ['decision' => 'reject']]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        self::assertCount(1, $client->request('GET', '/api/v1/me/contributions', ['headers' => self::json()])->toArray());
        $client->request('GET', "/api/v1/structures/{$network['france']}/contributions", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
    }
}
