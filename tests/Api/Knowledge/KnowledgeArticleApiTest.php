<?php

declare(strict_types=1);

namespace App\Tests\Api\Knowledge;

use ApiPlatform\Test\ApiTestCase;
use ApiPlatform\Test\Client;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;

final class KnowledgeArticleApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testReadingDependsOnTheDiffusionLevel(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('marc@adess.test');
        self::habilitations()->grant('marc@adess.test', $network['france'], 'member');
        self::accounts()->create('bob@adess.test');
        self::habilitations()->grant('bob@adess.test', $network['belgium'], 'member');
        self::accounts()->create('chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        self::signedInAs($client, 'lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');

        $ids = [];
        foreach (['public', 'members', 'structure', 'restricted'] as $level) {
            $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Fiche '.$level, 'content' => 'Conduite à tenir en cas de crue', 'level' => $level]])->toArray();
            self::assertResponseStatusCodeSame(201);
            self::assertIsString($article['id']);
            $ids[$level] = $article['id'];
        }
        $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['belgium'], 'title' => 'X', 'content' => 'Y', 'level' => 'public']]);
        self::assertResponseStatusCodeSame(403);
        $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'X', 'content' => 'Y', 'level' => 'secret']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        foreach ($ids as $id) {
            $client->request('POST', "/api/v1/knowledge-articles/{$id}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'submit']]);
            $client->request('POST', "/api/v1/knowledge-articles/{$id}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
            self::assertResponseIsSuccessful();
        }

        $anonymous = static::createClient();
        self::assertSame([], self::titles($anonymous), 'Validating the content does not authorise its diffusion outside the structure.');
        $client = static::createClient();
        $client->loginUser(self::accounts()->securityUser('bob@adess.test'));
        self::assertSame([], self::titles($client));

        self::accounts()->create('admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['france'], 'admin');
        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        foreach (['public', 'members'] as $level) {
            $decided = $client->request('POST', "/api/v1/knowledge-articles/{$ids[$level]}/use-decisions", ['headers' => self::json(), 'json' => ['decision' => 'authorise_diffusion']])->toArray();
            self::assertResponseIsSuccessful();
            self::assertSame($level, $decided['effectiveLevel']);
            self::assertSame($level, $decided['authorisedLevel']);
            self::assertIsArray($decided['decisions']);
            self::assertSame([['diffusion_authorised', $level]], array_map(static fn (mixed $decision): array => \is_array($decision) ? [$decision['kind'] ?? null, $decision['scope'] ?? null] : [], $decided['decisions']));
        }

        $anonymous = static::createClient();
        self::assertSame(['Fiche public'], self::titles($anonymous));
        $anonymous->request('GET', "/api/v1/knowledge-articles/{$ids['members']}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        $client = static::createClient();
        $client->loginUser(self::accounts()->securityUser('bob@adess.test'));
        self::assertSame(['Fiche members', 'Fiche public'], self::titles($client));
        $client->loginUser(self::accounts()->securityUser('marc@adess.test'));
        self::assertSame(['Fiche members', 'Fiche public', 'Fiche structure'], self::titles($client));
        $client->request('GET', "/api/v1/knowledge-articles/{$ids['restricted']}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        self::assertCount(4, self::titles($client));
        $client->request('GET', "/api/v1/knowledge-articles/{$ids['restricted']}", ['headers' => self::json()]);
        self::assertResponseIsSuccessful();

        self::accounts()->create('sans-adhesion@adess.test');
        $client->loginUser(self::accounts()->securityUser('sans-adhesion@adess.test'));
        self::assertSame(['Fiche public'], self::titles($client), 'A validated account without membership is not a member.');
        $client->request('GET', "/api/v1/knowledge-articles/{$ids['members']}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        self::accounts()->create('plateforme@adess.test', 'Admin plateforme', 'active', true);
        $client->loginUser(self::accounts()->securityUser('plateforme@adess.test'));
        self::assertSame(['Fiche public'], self::titles($client), 'Administering the platform opens no confidential article.');
        foreach (['members', 'structure', 'restricted'] as $level) {
            $client->request('GET', "/api/v1/knowledge-articles/{$ids[$level]}", ['headers' => self::json()]);
            self::assertResponseStatusCodeSame(404, $level);
        }
    }

    public function testOnlyAnAdministratorOfTheStructureDecidesTheUseOfAValidatedArticle(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        self::accounts()->create('admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['france'], 'admin');
        self::accounts()->create('bob@adess.test');
        self::habilitations()->grant('bob@adess.test', $network['belgium'], 'admin');
        self::signedInAs($client, 'lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        $ids = [];
        foreach (['public', 'structure'] as $level) {
            $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Fiche '.$level, 'content' => 'Contenu', 'level' => $level]])->toArray();
            self::assertIsString($article['id']);
            $ids[$level] = $article['id'];
        }
        $url = "/api/v1/knowledge-articles/{$ids['public']}/use-decisions";

        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'authorise_diffusion']]);
        self::assertResponseStatusCodeSame(422, 'A draft is not diffused.');
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'publish_everywhere']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        foreach ($ids as $id) {
            $client->request('POST', "/api/v1/knowledge-articles/{$id}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'submit']]);
            $validated = $client->request('POST', "/api/v1/knowledge-articles/{$id}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'validate']])->toArray();
        }
        self::assertSame('validated', $validated['status'] ?? null);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'authorise_diffusion']]);
        self::assertResponseStatusCodeSame(403, 'Validating the content is not authorising its diffusion: the coordinator may not.');

        $client->loginUser(self::accounts()->securityUser('bob@adess.test'));
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'authorise_diffusion']]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        $client->request('POST', "/api/v1/knowledge-articles/{$ids['structure']}/use-decisions", ['headers' => self::json(), 'json' => ['decision' => 'authorise_diffusion']]);
        self::assertResponseStatusCodeSame(422, 'An article kept inside its structure needs no diffusion authorisation.');
        $client->request('POST', "/api/v1/knowledge-articles/{$ids['structure']}/use-decisions", ['headers' => self::json(), 'json' => ['decision' => 'allow_ai']]);
        self::assertResponseStatusCodeSame(422, 'Only a public article may be processed by an AI.');
        $article = $client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'authorise_diffusion']])->toArray();
        self::assertResponseIsSuccessful();
        self::assertSame('public', $article['effectiveLevel']);
        self::assertFalse($article['aiProcessingAllowed']);
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'authorise_diffusion']]);
        self::assertResponseStatusCodeSame(422, 'Already authorised.');
        self::assertTrue($client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'allow_ai']])->toArray()['aiProcessingAllowed']);
        $withdrawn = $client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'withdraw_diffusion']])->toArray();
        self::assertSame('structure', $withdrawn['effectiveLevel']);
        self::assertIsArray($withdrawn['decisions']);
        self::assertCount(3, $withdrawn['decisions'], 'Every decision is kept.');

        self::assertSame([], self::titles(static::createClient()));

        $client = static::createClient();
        $client->request('POST', $url, ['headers' => self::json(), 'json' => ['decision' => 'authorise_diffusion']]);
        self::assertResponseStatusCodeSame(401);
    }

    public function testACoordinatorQualifiesTheArticleOfAnother(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        self::accounts()->create('marc@adess.test');
        self::habilitations()->grant('marc@adess.test', $network['france'], 'member');
        self::signedInAs($client, 'lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'coordinator');
        $article = $client->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Fiche', 'content' => 'Contenu', 'level' => 'members']])->toArray();
        self::assertIsString($article['id']);
        $url = "/api/v1/knowledge-articles/{$article['id']}";
        self::assertSame(['submit'], $article['transitions'] ?? null);

        $client->loginUser(self::accounts()->securityUser('marc@adess.test'));
        $client->request('GET', $url, ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $submitted = $client->request('POST', "{$url}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'submit']])->toArray();
        self::assertSame('in_review', $submitted['status']);
        self::assertSame(['request_changes'], $submitted['transitions']);
        $client->request('POST', "{$url}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('PUT', $url, ['headers' => self::json(), 'json' => ['title' => 'Fiche', 'content' => 'Nouveau', 'level' => 'members']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('chef@adess.test'));
        self::assertSame('validated', $client->request('POST', "{$url}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'validate']])->toArray()['status']);
        $client->request('POST', "{$url}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'submit']]);
        self::assertResponseStatusCodeSame(422);

        $client->loginUser(self::accounts()->securityUser('marc@adess.test'));
        $client->request('GET', $url, ['headers' => self::json()]);
        self::assertResponseIsSuccessful();
        $client->request('POST', "{$url}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'archive']]);
        self::assertResponseStatusCodeSame(403);
    }

    /**
     * @return list<string>
     */
    private static function titles(Client $client): array
    {
        $titles = array_map(static fn (mixed $article): string => \is_array($article) && \is_string($article['title'] ?? null) ? $article['title'] : '', $client->request('GET', '/api/v1/knowledge-articles', ['headers' => self::json()])->toArray());
        sort($titles);

        return $titles;
    }
}
