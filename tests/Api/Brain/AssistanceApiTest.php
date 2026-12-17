<?php

declare(strict_types=1);

namespace App\Tests\Api\Brain;

use ApiPlatform\Test\ApiTestCase;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\SkillFactory;

final class AssistanceApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testACoordinatorGetsExplainedRecommendations(): void
    {
        $client = static::createClient();
        $network = self::network();
        $client->request('POST', '/api/v1/assistance', ['headers' => self::json(), 'json' => ['need' => 'crue']]);
        self::assertResponseStatusCodeSame(401);

        self::accounts()->create('marc@adess.test', 'Marc Secouriste');
        self::habilitations()->grant('marc@adess.test', $network['france'], 'member');
        self::accounts()->create('bob@adess.test', 'Bob Belge');
        self::habilitations()->grant('bob@adess.test', $network['belgium'], 'member');
        $skills = self::getContainer()->get(SkillFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($skills instanceof SkillFactory);
        $skills->create('premiers-secours', 'Secourisme', 'First aid');
        $skills->verified('marc@adess.test', 'premiers-secours');
        $skills->verified('bob@adess.test', 'premiers-secours');

        self::signedInAs($client, 'admin@adess.test', 'active', true);
        $client->request('POST', '/api/v1/themes', ['headers' => self::json(), 'json' => ['code' => 'inondation', 'labelFr' => 'Inondation', 'labelEn' => 'Flood', 'keywords' => 'crue digue']]);
        $chef = static::createClient();
        self::signedInAs($chef, 'chef@adess.test');
        self::habilitations()->grant('chef@adess.test', $network['france'], 'coordinator');
        self::accounts()->create('lea@adess.test');
        self::habilitations()->grant('lea@adess.test', $network['france'], 'member');
        $chef->loginUser(self::accounts()->securityUser('lea@adess.test'));
        $draft = $chef->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Brouillon crue', 'content' => 'Pas encore relu.', 'level' => 'members']])->toArray();
        $article = $chef->request('POST', '/api/v1/knowledge-articles', ['headers' => self::json(), 'json' => ['structureId' => $network['france'], 'title' => 'Accueillir les sinistrés', 'content' => 'Couvertures, repas, écoute.', 'level' => 'members']])->toArray();
        self::assertIsString($article['id']);
        $chef->request('POST', "/api/v1/knowledge-articles/{$article['id']}/themes", ['headers' => self::json(), 'json' => ['themes' => ['inondation']]]);
        $chef->request('POST', "/api/v1/knowledge-articles/{$article['id']}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'submit']]);
        $chef->request('POST', '/api/v1/assistance', ['headers' => self::json(), 'json' => ['need' => 'crue']]);
        self::assertResponseStatusCodeSame(403);

        $chef->loginUser(self::accounts()->securityUser('chef@adess.test'));
        $chef->request('POST', "/api/v1/knowledge-articles/{$article['id']}/qualification", ['headers' => self::json(), 'json' => ['transition' => 'validate']]);
        $chef->request('POST', '/api/v1/assistance', ['headers' => self::json(), 'json' => ['need' => '   ']]);
        self::assertResponseStatusCodeSame(422);
        $report = $chef->request('POST', '/api/v1/assistance', ['headers' => self::json(), 'json' => ['need' => 'Accueil de familles après une crue, il faut des secouristes']])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame(['Inondation'], $report['themes']);
        self::assertSame([[
            'id' => $article['id'],
            'label' => 'Accueillir les sinistrés',
            'score' => 5,
            'reasons' => [['rule' => 'theme', 'value' => 'Inondation (crue)'], ['rule' => 'title', 'value' => 'accueil']],
        ]], $report['articles']);
        self::assertNotContains($draft['id'] ?? null, array_column((array) $report['articles'], 'id'));
        self::assertSame([['label' => 'Marc Secouriste', 'reasons' => [['rule' => 'skill', 'value' => 'Secourisme']]]], array_map(
            static fn (mixed $member): array => \is_array($member) ? ['label' => $member['label'], 'reasons' => $member['reasons']] : [],
            (array) $report['members'],
        ));
    }
}
