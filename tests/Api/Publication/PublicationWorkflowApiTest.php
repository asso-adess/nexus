<?php

declare(strict_types=1);

namespace App\Tests\Api\Publication;

use ApiPlatform\Test\ApiTestCase;
use ApiPlatform\Test\Client;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Clock\Clock;
use Symfony\Component\Clock\MockClock;
use Symfony\Component\Clock\NativeClock;
use Symfony\Component\Console\Tester\CommandTester;

final class PublicationWorkflowApiTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    protected function tearDown(): void
    {
        Clock::set(new NativeClock());
        parent::tearDown();
    }

    public function testCoordinatorsSubmitAndAdministratorsReviewPublishAndUnpublish(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::accounts()->create('admin@adess.test', 'Ada Admin');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        self::signedInAs($client, 'coord@adess.test');
        self::habilitations()->grant('coord@adess.test', $network['belgium'], 'coordinator');
        $id = self::write($client, $network['belgium'], 'Canicule');

        $submitted = self::move($client, $id, 'submit', 200);
        self::assertSame(['in_review', []], [$submitted['status'], $submitted['transitions']], 'A coordinator cannot review.');
        $client->request('POST', "/api/v1/publications/{$id}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'publish']]);
        self::assertResponseStatusCodeSame(403);
        $client->request('POST', "/api/v1/publications/{$id}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'fly']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', '/api/v1/publications/00000000-0000-7000-8000-000000000000/transitions', ['headers' => self::json(), 'json' => ['transition' => 'submit']]);
        self::assertResponseStatusCodeSame(404);

        $client->loginUser(self::accounts()->securityUser('admin@adess.test'));
        $changes = self::move($client, $id, 'request_changes', 200);
        self::assertSame('draft', $changes['status']);
        self::assertSame(['submit', 'publish', 'schedule'], $changes['transitions']);
        self::move($client, $id, 'unpublish', 422);
        $published = self::move($client, $id, 'publish', 200);
        self::assertSame(['published', ['unpublish']], [$published['status'], $published['transitions']]);
        self::assertSiteCount($client, 1);

        $unpublished = self::move($client, $id, 'unpublish', 200);
        self::assertSame('unpublished', $unpublished['status']);
        self::assertSiteCount($client, 0);
        $client->request('GET', '/api/v1/sites/ADESS-BE/fr/articles/canicule', ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        self::assertSame($published['publishedAt'], self::move($client, $id, 'publish', 200)['publishedAt'], 'Put back online, it keeps its first publication date.');
    }

    public function testAScheduledArticleGoesOnlineAtItsDate(): void
    {
        Clock::set(new MockClock('2026-12-01 10:00:00 UTC'));
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'admin@adess.test');
        self::habilitations()->grant('admin@adess.test', $network['belgium'], 'admin');
        $id = self::write($client, $network['belgium'], 'Vague de froid');

        $client->request('POST', "/api/v1/publications/{$id}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'schedule']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "/api/v1/publications/{$id}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'schedule', 'publishAt' => '2026-11-30T08:00:00+00:00']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('POST', "/api/v1/publications/{$id}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'schedule', 'publishAt' => 'demain']]);
        self::assertResponseStatusCodeSame(422);
        $scheduled = $client->request('POST', "/api/v1/publications/{$id}/transitions", ['headers' => self::json(), 'json' => ['transition' => 'schedule', 'publishAt' => '2026-12-03T08:00:00+00:00']])->toArray();
        self::assertSame(['scheduled', '2026-12-03T08:00:00+00:00', ['publish', 'unschedule']], [$scheduled['status'], $scheduled['publishedAt'], $scheduled['transitions']]);
        self::assertSiteCount($client, 0);

        Clock::set(new MockClock('2026-12-03 08:00:00 UTC'));
        self::assertSiteCount($client, 1);
        $command = new CommandTester(new Application(self::$kernel ?? throw new \LogicException('No kernel.'))->find('app:publications:publish-due'));
        $command->execute([]);
        $command->assertCommandIsSuccessful();
        self::assertStringContainsString('1 article(s) published.', $command->getDisplay());
        $command->execute([]);
        self::assertStringContainsString('0 article(s) published.', $command->getDisplay());
        $article = $client->request('GET', "/api/v1/publications/{$id}", ['headers' => self::json()])->toArray();
        self::assertIsArray($article['publication']);
        self::assertSame(['published', '2026-12-03T08:00:00+00:00'], [$article['publication']['status'], $article['publication']['publishedAt']]);
    }

    public function testEveryRevisionIsKeptAndCanBeRestored(): void
    {
        $client = static::createClient();
        $network = self::network();
        self::signedInAs($client, 'coord@adess.test');
        self::habilitations()->grant('coord@adess.test', $network['belgium'], 'coordinator');
        $id = self::write($client, $network['belgium'], 'Premiers secours');

        $edit = ['title' => 'Premiers secours à l\'école', 'body' => 'Version 2', 'tags' => ['ecole']];
        $revised = $client->request('PUT', "/api/v1/publications/{$id}", ['headers' => self::json(), 'json' => $edit])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame(['Premiers secours à l\'école', 'premiers-secours', ['ecole']], [$revised['title'], $revised['slug'], $revised['tags']], 'The address does not change by itself.');
        $client->request('PUT', "/api/v1/publications/{$id}", ['headers' => self::json(), 'json' => ['title' => '', 'body' => 'x']]);
        self::assertResponseStatusCodeSame(422);
        $client->request('PUT', '/api/v1/publications/00000000-0000-7000-8000-000000000000', ['headers' => self::json(), 'json' => $edit]);
        self::assertResponseStatusCodeSame(404);
        self::write($client, $network['belgium'], 'Autre article');
        $client->request('PUT', "/api/v1/publications/{$id}", ['headers' => self::json(), 'json' => ['slug' => 'autre-article'] + $edit]);
        self::assertResponseStatusCodeSame(409);

        $editor = $client->request('GET', "/api/v1/publications/{$id}", ['headers' => self::json()])->toArray();
        self::assertIsArray($editor['revisions']);
        self::assertSame([2, 1], array_column($editor['revisions'], 'number'));
        self::assertSame(['Premiers secours à l\'école', 'Premiers secours'], array_column($editor['revisions'], 'title'));

        $restored = $client->request('POST', "/api/v1/publications/{$id}/revisions/1/restore", ['headers' => self::json()])->toArray();
        self::assertResponseStatusCodeSame(200);
        self::assertSame(['Premiers secours', 'Texte de Premiers secours'], [$restored['title'], $restored['body']]);
        $client->request('POST', "/api/v1/publications/{$id}/revisions/9/restore", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
        $revisions = $client->request('GET', "/api/v1/publications/{$id}", ['headers' => self::json()])->toArray()['revisions'];
        self::assertIsArray($revisions);
        self::assertCount(3, $revisions);

        self::signedInAs($client, 'stranger@adess.test');
        $client->request('GET', "/api/v1/publications/{$id}", ['headers' => self::json()]);
        self::assertResponseStatusCodeSame(404);
    }

    private static function write(Client $client, string $structure, string $title): string
    {
        $written = $client->request('POST', "/api/v1/structures/{$structure}/publications", ['headers' => self::json(), 'json' => ['language' => 'fr', 'title' => $title, 'body' => 'Texte de '.$title]])->toArray();
        self::assertResponseStatusCodeSame(201);
        self::assertIsString($written['id']);

        return $written['id'];
    }

    /**
     * @return array<mixed>
     */
    private static function move(Client $client, string $id, string $transition, int $status): array
    {
        $response = $client->request('POST', "/api/v1/publications/{$id}/transitions", ['headers' => self::json(), 'json' => ['transition' => $transition]]);
        self::assertResponseStatusCodeSame($status);

        return $status < 300 ? $response->toArray() : [];
    }

    private static function assertSiteCount(Client $client, int $count): void
    {
        $site = $client->request('GET', '/api/v1/sites/ADESS-BE/fr', ['headers' => self::json()])->toArray();
        self::assertIsArray($site['publications']);
        self::assertCount($count, $site['publications']);
    }
}
