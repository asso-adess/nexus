<?php

declare(strict_types=1);

namespace App\Tests\Api\Ai;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\FakeLanguageModel;

final class AiSuggestionApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    protected function tearDown(): void
    {
        FakeLanguageModel::enable(false);
        parent::tearDown();
    }

    public function testAiProposalsAreNeverPublishedWithoutAHuman(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('marc@adess.test');
        self::habilitations()->grant('marc@adess.test', $network['france'], 'member');
        self::signedInAs($client, 'lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Crue', 'content' => 'Couper le gaz. Monter à l\'étage. Attendre les secours.', 'level' => 'members']])->toArray();
        self::assertIsString($article['id']);
        $url = "/api/v1/knowledge-articles/{$article['id']}/summary-suggestions";

        $client->request('POST', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('AI assistance is disabled', (string) $client->getResponse()?->getContent(false));
        self::assertSame('draft', $client->request('GET', "/api/v1/knowledge-articles/{$article['id']}", ['headers' => self::json()])->toArray()['status']);

        FakeLanguageModel::enable();
        $suggestion = $client->request('POST', $url, ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertSame(['proposed', 'Résumé : Couper le gaz.'], [$suggestion['status'], $suggestion['text']]);
        self::assertIsString($suggestion['id']);
        $unchanged = $client->request('GET', "/api/v1/knowledge-articles/{$article['id']}", ['headers' => self::json()])->toArray()['content'];
        self::assertIsString($unchanged);
        self::assertStringNotContainsString('Résumé', $unchanged);

        $client->loginUser(self::accounts()->securityUser('marc@adess.test'));
        $client->request('POST', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $client->request('POST', '/api/v1/ai-suggestions/00000000-0000-7000-8000-000000000000/decision', ['headers' => self::json(), 'json' => ['decision' => 'accept']]);
        self::assertResponseStatusCodeSame(404);
        self::assertSame('accepted', $client->request('POST', "/api/v1/ai-suggestions/{$suggestion['id']}/decision", ['headers' => self::json(), 'json' => ['decision' => 'accept']])->toArray()['status']);
        $client->request('POST', "/api/v1/ai-suggestions/{$suggestion['id']}/decision", ['headers' => self::json(), 'json' => ['decision' => 'reject']]);
        self::assertResponseStatusCodeSame(422);
        $updated = $client->request('GET', "/api/v1/knowledge-articles/{$article['id']}", ['headers' => self::json()])->toArray();
        self::assertSame('draft', $updated['status']);
        self::assertIsString($updated['content']);
        self::assertStringStartsWith('Résumé : Couper le gaz.', $updated['content']);
        self::assertCount(1, $client->request('GET', $url, ['headers' => self::json()])->toArray());
    }
}
