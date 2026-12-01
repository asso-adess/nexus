<?php

declare(strict_types=1);

namespace App\Tests\Api\Exercise;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class ExerciseApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testACoordinatorPlansAnExerciseAndMembersRegister(): void
    {
        $client = static::createClient();
        $network = self::network();
        $client->request('POST', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json(), 'json' => []]);
        self::assertResponseStatusCodeSame(401);

        self::accounts()->create('lea@adess.test', 'Léa Bénévole');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        self::accounts()->create('bob@adess.test');
        self::habilitations()->grant('bob@adess.test', $network['belgium'], 'member');
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');

        $body = ['title' => 'Crue de la Seine', 'scenario' => 'Montée des eaux en 48 heures.', 'scheduledOn' => '2027-03-15'];
        $exercise = $client->request('POST', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json(), 'json' => $body])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame('planned', $exercise['status']);
        self::assertIsString($exercise['id']);
        $client->request('POST', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json(), 'json' => ['scheduledOn' => 'demain'] + $body]);
        self::assertResponseStatusCodeSame(422);
        $client->request('GET', '/api/v1/exercises/00000000-0000-7000-8000-000000000000', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $client->request('POST', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json(), 'json' => $body]);
        self::assertResponseStatusCodeSame(403);
        $registered = $client->request('POST', "/api/v1/exercises/{$exercise['id']}/registrations", ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertTrue($registered['registered']);
        self::assertSame([['Léa Bénévole']], array_map(static fn (mixed $participant): array => [\is_array($participant) ? $participant['displayName'] : null], \is_array($registered['participants']) ? $registered['participants'] : []));
        $client->request('POST', "/api/v1/exercises/{$exercise['id']}/registrations", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(409);
        $list = $client->request('GET', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json()])->toArray();
        self::assertSame(1, \is_array($list[0] ?? null) ? $list[0]['participantCount'] : null);

        $client->loginUser(self::accounts()->securityUser('bob@adess.test'));
        $client->request('POST', "/api/v1/exercises/{$exercise['id']}/registrations", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403);
    }
}
