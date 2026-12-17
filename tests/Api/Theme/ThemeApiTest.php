<?php

declare(strict_types=1);

namespace App\Tests\Api\Theme;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class ThemeApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testAdministratorsManageTheReferentialAndArticlesAreClassified(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        self::signedInAs($client, 'admin@adess.test', 'active', true);

        $theme = ['code' => 'inondation', 'labelFr' => 'Inondation', 'labelEn' => 'Flood', 'keywords' => 'crue, inondation, digue'];
        self::assertSame(['crue', 'inondation', 'digue'], $client->request('POST', '/api/v1/themes', ['headers' => self::json(), 'json' => $theme])->toArray()['keywords']);
        self::assertResponseStatusCodeSame(201);
        $client->request('POST', '/api/v1/themes', ['headers' => self::json(), 'json' => $theme]);
        self::assertResponseStatusCodeSame(409);
        $client->request('POST', '/api/v1/themes', ['headers' => self::json(), 'json' => ['keywords' => 'pas!valide'] + $theme + ['code' => 'x']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('PUT', '/api/v1/themes/inconnue', ['headers' => self::json(), 'json' => ['labelFr' => 'A', 'labelEn' => 'B', 'keywords' => '']]);
        self::assertResponseStatusCodeSame(404);
        self::assertSame('Floods', $client->request('PUT', '/api/v1/themes/inondation', ['headers' => self::json(), 'json' => ['labelFr' => 'Inondations', 'labelEn' => 'Floods', 'keywords' => 'crue']])->toArray()['labelEn']);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $client->request('POST', '/api/v1/themes', ['headers' => self::json(), 'json' => ['code' => 'canicule'] + $theme]);
        self::assertResponseStatusCodeSame(403);
        $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Sacs de sable', 'content' => 'Protéger les entrées.', 'level' => 'public']])->toArray();
        self::assertIsString($article['id']);
        $url = "/api/v1/knowledge-articles/{$article['id']}/themes";
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['themes' => ['inconnue']]]);
        self::assertResponseStatusCodeSame(404);
        self::assertSame(['inondation'], $client->request('POST', $url, ['headers' => self::json(), 'json' => ['themes' => ['inondation']]])->toArray()['themes']);
        self::assertResponseStatusCodeSame(200);
        self::assertCount(1, $client->request('GET', '/api/v1/knowledge-articles?theme=inondation', ['headers' => self::json()])->toArray());
        self::assertCount(0, $client->request('GET', '/api/v1/knowledge-articles?theme=canicule', ['headers' => self::json()])->toArray());

        $other = static::createClient();
        self::signedInAs($other, 'bob@adess.test');
        self::habilitations()->grant('bob@adess.test', $network['france'], 'member');
        $other->request('POST', $url, ['headers' => self::json(), 'json' => ['themes' => []]]);
        self::assertResponseStatusCodeSame(404);
        self::assertCount(1, $other->request('GET', '/api/v1/themes', ['headers' => self::json()])->toArray());
    }
}
