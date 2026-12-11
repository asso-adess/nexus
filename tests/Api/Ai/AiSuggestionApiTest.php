<?php

declare(strict_types=1);

namespace App\Tests\Api\Ai;

use ApiPlatform\Test\ApiTestCase;
use ApiPlatform\Test\Client;
use App\Domain\Entity\AiBudget;
use App\Domain\Port\Repository\AiUsageRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Structure\StructureId;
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
        $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Crue', 'content' => 'Couper le gaz. Monter à l\'étage. Attendre les secours.', 'level' => 'public']])->toArray();
        self::assertIsString($article['id']);
        $url = "/api/v1/knowledge-articles/{$article['id']}/summary-suggestions";
        $client->request('POST', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403, 'Public is not enough: its processing by an AI must be allowed.');
        self::assertStringContainsString('has not been allowed', (string) $client->getResponse()?->getContent(false));
        self::allowAi($client, $network['france'], $article['id'], 'lea@adess.test');

        $client->request('POST', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('AI assistance is disabled', (string) $client->getResponse()?->getContent(false));
        self::assertSame('draft', $client->request('GET', "/api/v1/knowledge-articles/{$article['id']}", ['headers' => self::json()])->toArray()['status']);

        FakeLanguageModel::enable();
        self::grantBudget($network['france'], 1000);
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

    public function testAiNeedsAnExpressActivationAndABudgetCoveringTheTextSent(): void
    {
        $client = static::createClient();
        $network = self::network();
        FakeLanguageModel::enable();
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Crue', 'content' => str_repeat('Couper le gaz. ', 10), 'level' => 'public']])->toArray();
        self::assertIsString($article['id']);
        self::allowAi($client, $network['france'], $article['id'], 'chef@adess.test');
        $url = "/api/v1/knowledge-articles/{$article['id']}/summary-suggestions";
        $client->request('POST', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('not activated', (string) $client->getResponse()?->getContent(false));
        $client->request('PUT', "/api/v1/structures/{$network['france']}/ai-budget", ['headers' => self::json(), 'json' => ['monthlyUnits' => 50]]);
        self::assertResponseStatusCodeSame(403);
        $client->request('PUT', "/api/v1/structures/{$network['france']}/ai-activation", ['headers' => self::json(), 'json' => ['enabled' => true]]);
        self::assertResponseStatusCodeSame(403, 'Only a platform administrator activates AI for a structure.');
        $client->request('GET', "/api/v1/structures/{$network['france']}/ai-usage", ['headers' => self::json()]);
        self::assertResponseIsSuccessful();

        self::accounts()->create('admin@adess.test', 'Ada Admin', 'active', true);
        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        $admin = $client;
        $admin->request('PUT', "/api/v1/structures/{$network['france']}/ai-budget", ['headers' => self::json(), 'json' => ['monthlyUnits' => -1]]);
        self::assertResponseStatusCodeSame(422);
        $admin->request('PUT', '/api/v1/structures/00000000-0000-7000-8000-000000000000/ai-budget', ['headers' => self::json(), 'json' => ['monthlyUnits' => 50]]);
        self::assertResponseStatusCodeSame(404);
        self::assertSame(50, $admin->request('PUT', "/api/v1/structures/{$network['france']}/ai-budget", ['headers' => self::json(), 'json' => ['monthlyUnits' => 50]])->toArray()['remaining']);
        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $client->request('POST', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422, 'A budget alone does not activate AI processing.');
        self::assertStringContainsString('not activated', (string) $client->getResponse()?->getContent(false));

        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        $admin->request('PUT', "/api/v1/structures/{$network['france']}/ai-activation", ['headers' => self::json(), 'json' => []]);
        self::assertResponseStatusCodeSame(422);
        $admin->request('PUT', '/api/v1/structures/00000000-0000-7000-8000-000000000000/ai-activation', ['headers' => self::json(), 'json' => ['enabled' => true]]);
        self::assertResponseStatusCodeSame(404);
        self::assertTrue($admin->request('PUT', "/api/v1/structures/{$network['france']}/ai-activation", ['headers' => self::json(), 'json' => ['enabled' => true]])->toArray()['enabled']);
        self::assertResponseStatusCodeSame(200);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $client->request('POST', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422, 'The text sent alone would exceed the 50 units left.');
        self::assertStringContainsString('nothing was sent', (string) $client->getResponse()?->getContent(false));
        self::assertSame(0, FakeLanguageModel::received(), 'The budget is checked before sending.');

        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        $admin->request('PUT', "/api/v1/structures/{$network['france']}/ai-budget", ['headers' => self::json(), 'json' => ['monthlyUnits' => 200]]);
        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $accepted = 0;
        for ($i = 0; $i < 10; ++$i) {
            $client->request('POST', $url, ['headers' => self::json()]);
            if (201 !== $client->getResponse()?->getStatusCode()) {
                break;
            }
            ++$accepted;
        }
        self::assertResponseStatusCodeSame(422, 'Requests stop before the budget is exceeded.');
        self::assertGreaterThan(0, $accepted);
        self::assertSame($accepted, FakeLanguageModel::received());
        $usage = $client->request('GET', "/api/v1/structures/{$network['france']}/ai-usage", ['headers' => self::json()])->toArray();
        self::assertIsInt($usage['usedThisMonth']);
        self::assertLessThanOrEqual(200, $usage['usedThisMonth'], 'The monthly budget is never exceeded.');
        self::assertIsArray($usage['log']);
        $purposes = array_map(static fn (mixed $entry): mixed => \is_array($entry) ? [$entry['member'], $entry['purpose'], $entry['units']] : null, $usage['log']);
        self::assertContains(['Ada Admin', 'activation', 0], $purposes, 'The activation is traced in the usage log.');
        self::assertContains(['Membre chef@adess.test', 'summary', 39], $purposes);

        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        self::assertFalse($admin->request('PUT', "/api/v1/structures/{$network['france']}/ai-activation", ['headers' => self::json(), 'json' => ['enabled' => false]])->toArray()['enabled']);
        $admin->request('PUT', "/api/v1/structures/{$network['france']}/ai-budget", ['headers' => self::json(), 'json' => ['monthlyUnits' => 100000]]);
        self::assertResponseStatusCodeSame(200);
        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $client->request('POST', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(422, 'A deactivation stops AI processing whatever the budget left.');
        self::assertStringContainsString('not activated', (string) $client->getResponse()?->getContent(false));
    }

    public function testOnlyAPublicArticleIsEverSentToTheProvider(): void
    {
        $client = static::createClient();
        $network = self::network();
        FakeLanguageModel::enable();
        self::grantBudget($network['france'], 1000);
        self::signedInAs($client, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');

        foreach (['members', 'structure', 'restricted'] as $level) {
            $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Fiche '.$level, 'content' => 'Informations internes de la structure.', 'level' => $level]])->toArray();
            self::assertIsString($article['id']);
            $client->request('POST', "/api/v1/knowledge-articles/{$article['id']}/summary-suggestions", ['headers' => self::json()]);
            self::assertResponseStatusCodeSame(403, $level);
            self::assertStringContainsString('Only a public article', (string) $client->getResponse()?->getContent(false));
        }
        $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Fiche publique', 'content' => 'Conditions d\'exploitation non précisées.', 'level' => 'public']])->toArray();
        self::assertIsString($article['id']);
        $client->request('POST', "/api/v1/knowledge-articles/{$article['id']}/summary-suggestions", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(403, 'A public article is not sent unless its processing was allowed.');
        self::assertSame(0, FakeLanguageModel::received(), 'Nothing left the ecosystem.');
        self::assertSame(0, $client->request('GET', "/api/v1/structures/{$network['france']}/ai-usage", ['headers' => self::json()])->toArray()['usedThisMonth']);
    }

    /**
     * An administrator of the structure allows the processing of the article by an AI, then the
     * test goes on as the given account.
     */
    private static function allowAi(Client $client, string $structureId, string $articleId, string $backTo): void
    {
        self::accounts()->create('gestion@adess.test');
        self::habilitations()->grant('gestion@adess.test', $structureId, 'admin');
        $client->loginUser(self::accounts()->securityUser('gestion@adess.test'));
        $client->request('POST', "/api/v1/knowledge-articles/{$articleId}/use-decisions", ['headers' => self::json(), 'json' => ['decision' => 'allow_ai']]);
        self::assertResponseIsSuccessful();
        $client->loginUser(self::accounts()->securityUser($backTo));
    }

    private static function grantBudget(string $structureId, int $units): void
    {
        $usages = self::getContainer()->get(AiUsageRepositoryInterface::class);
        $budget = new AiBudget(StructureId::make($structureId), new UsageUnits($units), AccountId::make('00000000-0000-7000-8000-000000000000'), new \DateTimeImmutable());
        $budget->switch(true, AccountId::make('00000000-0000-7000-8000-000000000000'), new \DateTimeImmutable());
        $usages->saveBudget($budget);
    }
}
