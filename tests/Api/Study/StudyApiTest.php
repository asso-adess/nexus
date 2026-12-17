<?php

declare(strict_types=1);

namespace App\Tests\Api\Study;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class StudyApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAStudyIsWrittenTogetherValidatedByAnotherCoordinatorAndPublished(): void
    {
        $client = static::createClient();
        $network = self::network();
        $url = "/api/v1/structures/{$network['france']}/studies";
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['title' => 'Précarité', 'problem' => 'Qui ?']]);
        self::assertResponseStatusCodeSame(401);

        self::signedInAs($client, 'lead@adess.test');
        self::accounts()->create('lea@adess.test', 'Léa Contributrice');
        self::accounts()->create('rev@adess.test', 'Rémi Relecteur');
        self::accounts()->create('out@adess.test', 'Olga Extérieure');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        self::habilitations()->grant('rev@adess.test', $network['france'], 'coordinator');
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['title' => 'Précarité', 'problem' => 'Qui ?']]);
        self::assertResponseStatusCodeSame(403);
        self::habilitations()->grant('lead@adess.test', $network['france'], 'coordinator');
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['title' => '', 'problem' => 'Qui ?']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/structures/00000000-0000-7000-8000-000000000000/studies', ['headers' => self::json(), 'json' => ['title' => 'Précarité', 'problem' => 'Qui ?']]);
        self::assertResponseStatusCodeSame(404);
        $study = $client->request('POST', $url, ['headers' => self::json(), 'json' => ['title' => 'Précarité alimentaire', 'problem' => 'Qui ne vient plus aux distributions ?']])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame(['draft', 'Membre lead@adess.test', []], [$study['status'], $study['lead'], $study['transitions']]);
        self::assertIsString($study['id']);
        $base = "/api/v1/studies/{$study['id']}";

        $client->request('POST', "$base/transitions", ['headers' => self::json(), 'json' => ['transition' => 'submit']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "$base/contributors", ['headers' => self::json(), 'json' => ['email' => 'out@adess.test']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "$base/contributors", ['headers' => self::json(), 'json' => ['email' => 'lea@adess.test']]);
        self::assertResponseStatusCodeSame(200);
        $client->request('POST', "$base/contributors", ['headers' => self::json(), 'json' => ['email' => 'lea@adess.test']]);
        self::assertResponseStatusCodeSame(409);
        self::assertCount(1, $client->request('GET', $url, ['headers' => self::json()])->toArray());

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $client->request('POST', "$base/contributors", ['headers' => self::json(), 'json' => ['email' => 'rev@adess.test']]);
        self::assertResponseStatusCodeSame(403);
        $written = $client->request('PUT', "$base/analysis", ['headers' => self::json(), 'json' => ['analysis' => 'Les familles monoparentales décrochent.']])->toArray();
        self::assertSame(['Léa Contributrice'], $written['contributors']);
        self::assertSame(['submit'], $written['transitions']);
        $client->request('POST', "$base/transitions", ['headers' => self::json(), 'json' => ['transition' => 'submit']]);
        self::assertResponseStatusCodeSame(200);
        $client->request('PUT', "$base/analysis", ['headers' => self::json(), 'json' => ['analysis' => 'Trop tard']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "$base/transitions", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        self::assertResponseStatusCodeSame(403);

        $client->loginUser(self::accounts()->securityUser('lead@adess.test'));
        $client->request('POST', "$base/transitions", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "$base/publication", ['headers' => self::json(), 'json' => []]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('rev@adess.test'));
        self::assertSame(['request_changes', 'validate'], $client->request('GET', $base, ['headers' => self::json()])->toArray()['transitions']);
        $client->request('POST', "$base/transitions", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        self::assertResponseStatusCodeSame(200);
        $published = $client->request('POST', "$base/publication", ['headers' => self::json(), 'json' => ['level' => 'public']])->toArray();
        self::assertSame('published', $published['status']);
        self::assertIsString($published['articleId']);
        $article = $client->request('GET', "/api/v1/knowledge-articles/{$published['articleId']}", ['headers' => self::json()])->toArray();
        self::assertSame(['Précarité alimentaire', 'validated'], [$article['title'], $article['status']]);

        $client->loginUser(self::accounts()->securityUser('out@adess.test'));
        $client->request('GET', $base, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        $client->request('GET', '/api/v1/studies/unknown', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }
}
