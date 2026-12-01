<?php

declare(strict_types=1);

namespace App\Tests\Functional\Fixtures;

use ApiPlatform\Test\ApiTestCase;
use App\Infrastructure\Persistence\Doctrine\Fixtures\DemoDirectory;
use App\Tests\Api\AuthenticationTrait;
use App\Tests\Api\DatabaseResetTrait;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * The demo data loads through the use cases and covers each component of the ecosystem.
 */
final class DemoFixturesTest extends ApiTestCase
{
    use AuthenticationTrait;
    use DatabaseResetTrait;

    protected static ?bool $alwaysBootKernel = true;

    public function testTheDemoDataCoversEachComponent(): void
    {
        $client = static::createClient();
        $application = new Application(self::$kernel ?? throw new \LogicException('No kernel.'));
        $command = new CommandTester($application->find('doctrine:fixtures:load'));
        $command->execute(['--no-interaction' => true], ['interactive' => false]);
        $command->assertCommandIsSuccessful();

        $belgium = $client->request('GET', '/api/v1/sites/ADESS-BE/nl', ['headers' => self::json()])->toArray();
        self::assertIsArray($belgium['publications']);
        self::assertCount(1, $belgium['publications']);
        $blog = $client->request('GET', '/api/v1/sites/ADESS-FR/fr?category=prevention', ['headers' => self::json()])->toArray();
        self::assertIsArray($blog['publications']);
        self::assertCount(2, $blog['publications']);
        self::assertIsArray($blog['categories']);
        self::assertCount(4, $blog['categories']);
        $articles = $client->request('GET', '/api/v1/knowledge-articles', ['headers' => self::json()])->toArray();
        self::assertCount(2, $articles, 'Anonymous visitors see the validated public article and the published study only.');

        $client->loginUser(self::accounts()->securityUser(DemoDirectory::COORDINATOR));
        $structure = self::getContainer()->get(DemoDirectory::class)->structure('ADESS-FR');
        $studies = $client->request('GET', "/api/v1/structures/{$structure}/studies", ['headers' => self::json()])->toArray();
        self::assertCount(2, $studies);
        $exercises = $client->request('GET', "/api/v1/structures/{$structure}/exercises", ['headers' => self::json()])->toArray();
        self::assertCount(2, $exercises);
        $usage = $client->request('GET', "/api/v1/structures/{$structure}/ai-usage", ['headers' => self::json()])->toArray();
        self::assertSame(5000, $usage['monthlyUnits']);

        $client->loginUser(self::accounts()->securityUser(DemoDirectory::VOLUNTEER));
        self::assertNotEmpty($client->request('GET', '/api/v1/me/attestations', ['headers' => self::json()])->toArray());
    }
}
