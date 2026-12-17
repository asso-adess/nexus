<?php

declare(strict_types=1);

namespace App\Tests\Api\Attestation;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\SkillFactory;

final class AttestationApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAnAdministratorIssuesAnAttestationAnyoneCanVerify(): void
    {
        $client = static::createClient();
        $network = self::network();
        $skills = static::getContainer()->get(SkillFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($skills instanceof SkillFactory);
        $skills->create('first-aid', 'Premiers secours');
        $lea = self::accounts()->create('lea@adess.test', 'Léa Bénévole');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        $skills->verified('lea@adess.test', 'first-aid');
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'admin');

        $client->request('POST', "/api/v1/structures/{$network['france']}/attestations", ['headers' => self::json(), 'json' => ['accountId' => $lea]]);
        self::assertResponseStatusCodeSame(422);

        $project = $client->request('POST', "/api/v1/structures/{$network['france']}/projects", ['headers' => self::json(), 'json' => ['name' => 'Crues', 'description' => 'Saison']])->toArray();
        self::assertIsString($project['id']);
        $mission = $client->request('POST', "/api/v1/projects/{$project['id']}/missions", ['headers' => self::json(), 'json' => ['title' => 'Accueil', 'description' => 'Samedi', 'dueOn' => '2099-06-01']])->toArray();
        self::assertIsString($mission['id']);
        $client->request('POST', "/api/v1/missions/{$mission['id']}/assignments", ['headers' => self::json(), 'json' => ['accountId' => $lea]]);
        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $contribution = $client->request('POST', "/api/v1/missions/{$mission['id']}/contributions", ['headers' => self::json(), 'json' => ['minutes' => 240, 'description' => 'Accueil']])->toArray();
        self::assertIsString($contribution['id']);
        $client->request('POST', "/api/v1/structures/{$network['france']}/attestations", ['headers' => self::json(), 'json' => ['accountId' => $lea]]);
        self::assertResponseStatusCodeSame(403);
        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $client->request('POST', "/api/v1/contributions/{$contribution['id']}/review", ['headers' => self::json(), 'json' => ['decision' => 'validate']]);

        $attestation = $client->request('POST', "/api/v1/structures/{$network['france']}/attestations", ['headers' => self::json(), 'json' => ['accountId' => $lea]])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame(240, $attestation['validatedMinutes']);
        self::assertSame(['first-aid'], $attestation['verifiedSkills']);
        self::assertIsString($attestation['code']);

        $anonymous = static::createClient();
        $verified = $anonymous->request('GET', "/api/v1/attestations/{$attestation['code']}", ['headers' => self::json()])->toArray();
        self::assertResponseIsSuccessful();
        self::assertSame('Léa Bénévole', $verified['holderName']);
        self::assertSame(['code', 'holderName', 'structureName', 'validatedMinutes', 'verifiedSkills', 'issuedOn'], array_keys($verified));
        $anonymous->request('GET', '/api/v1/attestations/AAAA-BBBB-CCCC', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }
}
