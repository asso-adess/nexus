<?php

declare(strict_types=1);

namespace App\Tests\Api\Exercise;

use ApiPlatform\Test\ApiTestCase;
use App\Domain\ValueObject\Activation\Component;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\FakeComponentAccess;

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

    public function testGlobalCrisisStaysClosedUntilItsConditionsAreMet(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        $exercise = $client->request('POST', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json(), 'json' => ['title' => 'Crue', 'scenario' => 'Montée des eaux.', 'scheduledOn' => '2027-03-15']])->toArray();
        self::assertIsString($exercise['id']);

        FakeComponentAccess::close(Component::GlobalCrisis);
        try {
            foreach ([['GET', "/api/v1/structures/{$network['france']}/exercises"], ['GET', "/api/v1/exercises/{$exercise['id']}"]] as [$method, $url]) {
                $client->request($method, $url, ['headers' => self::json()]);
                self::assertResponseStatusCodeSame(403, $url);
                self::assertStringContainsString('ADESS Global Crisis is closed', (string) $client->getResponse()?->getContent(false));
            }
            $client->request('POST', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json(), 'json' => ['title' => 'Canicule', 'scenario' => 'Chaleur.', 'scheduledOn' => '2027-07-15']]);
            self::assertResponseStatusCodeSame(403);
        } finally {
            FakeComponentAccess::openAll();
        }
        $client->request('GET', "/api/v1/exercises/{$exercise['id']}", ['headers' => self::json()]);
        self::assertResponseIsSuccessful();
    }

    public function testACoordinatorConductsTheExerciseWithInjects(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        $exercise = $client->request('POST', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json(), 'json' => ['title' => 'Crue', 'scenario' => 'Montée des eaux.', 'scheduledOn' => '2027-03-15']])->toArray();
        self::assertIsString($exercise['id']);
        $url = "/api/v1/exercises/{$exercise['id']}";
        self::assertSame(['start'], $exercise['transitions']);

        $scheduled = $client->request('POST', "{$url}/injects", ['headers' => self::json(), 'json' => ['title' => 'Appel du maire', 'message' => 'Il demande un point de situation.', 'offsetMinutes' => 30]])->toArray();
        self::assertResponseStatusCodeSame(201);
        $client->request('POST', "{$url}/injects", ['headers' => self::json(), 'json' => ['title' => 'X', 'message' => 'Y', 'offsetMinutes' => -5]]);
        self::assertResponseStatusCodeSame(422);
        self::assertIsArray($scheduled['injects']);
        self::assertIsArray($scheduled['injects'][0]);
        self::assertSame('T+00:30', $scheduled['injects'][0]['offset']);
        $injectId = $scheduled['injects'][0]['id'];
        self::assertIsString($injectId);
        $client->request('POST', "/api/v1/injects/{$injectId}/release", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/injects/00000000-0000-7000-8000-000000000000/release', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        self::assertSame([], $client->request('GET', $url, ['headers' => self::json()])->toArray()['injects']);
        $client->request('POST', "{$url}/conduct", ['headers' => self::json(), 'json' => ['transition' => 'start']]);
        self::assertResponseStatusCodeSame(403);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        self::assertSame('running', $client->request('POST', "{$url}/conduct", ['headers' => self::json(), 'json' => ['transition' => 'start']])->toArray()['status']);
        self::assertResponseStatusCodeSame(200);
        $client->request('POST', "{$url}/conduct", ['headers' => self::json(), 'json' => ['transition' => 'start']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "/api/v1/injects/{$injectId}/release", ['headers' => self::json()]);
        self::assertResponseIsSuccessful();
        $finished = $client->request('POST', "{$url}/conduct", ['headers' => self::json(), 'json' => ['transition' => 'finish']])->toArray();
        self::assertSame('finished', $finished['status']);
        self::assertSame(['started', 'inject', 'finished'], array_map(static fn (mixed $entry): mixed => \is_array($entry) ? $entry['event'] : null, \is_array($finished['timeline']) ? $finished['timeline'] : []));

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        self::assertCount(1, (array) $client->request('GET', $url, ['headers' => self::json()])->toArray()['injects']);
        $client->request('POST', "{$url}/registrations", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);
    }

    public function testTheLessonsOfAFinishedExerciseAreCapitalised(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        $exercise = $client->request('POST', "/api/v1/structures/{$network['france']}/exercises", ['headers' => self::json(), 'json' => ['title' => 'Crue', 'scenario' => 'Montée des eaux.', 'scheduledOn' => '2027-03-15']])->toArray();
        self::assertIsString($exercise['id']);
        $url = "/api/v1/exercises/{$exercise['id']}";
        $lesson = ['kind' => 'improvement', 'content' => 'Prévoir des radios de secours.'];
        $client->request('POST', "{$url}/lessons", ['headers' => self::json(), 'json' => $lesson]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "{$url}/conduct", ['headers' => self::json(), 'json' => ['transition' => 'start']]);
        $client->request('POST', "{$url}/conduct", ['headers' => self::json(), 'json' => ['transition' => 'finish']]);

        $recorded = $client->request('POST', "{$url}/lessons", ['headers' => self::json(), 'json' => $lesson])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertIsArray($recorded['lessons']);
        self::assertIsArray($recorded['lessons'][0]);
        $lessonId = $recorded['lessons'][0]['id'];
        self::assertIsString($lessonId);
        $client->request('POST', '/api/v1/lessons/00000000-0000-7000-8000-000000000000/capitalisation', ['headers' => self::json(), 'json' => ['title' => 'Radios']]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $client->request('POST', "{$url}/lessons", ['headers' => self::json(), 'json' => $lesson]);
        self::assertResponseStatusCodeSame(403);
        $client->request('POST', "/api/v1/lessons/{$lessonId}/capitalisation", ['headers' => self::json(), 'json' => ['title' => 'Radios']]);
        self::assertResponseStatusCodeSame(403);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $article = $client->request('POST', "/api/v1/lessons/{$lessonId}/capitalisation", ['headers' => self::json(), 'json' => ['title' => 'Radios de secours', 'level' => 'members']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame('draft', $article['status']);
        self::assertIsString($article['content']);
        self::assertStringContainsString('RETEX : Crue', $article['content']);
        $client->request('POST', "/api/v1/lessons/{$lessonId}/capitalisation", ['headers' => self::json(), 'json' => ['title' => 'Radios de secours']]);
        self::assertResponseStatusCodeSame(409);
        self::assertSame($article['id'], ((array) ((array) $client->request('GET', $url, ['headers' => self::json()])->toArray()['lessons'])[0])['articleId']);
    }
}
