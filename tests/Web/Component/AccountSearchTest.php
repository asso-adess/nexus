<?php

declare(strict_types=1);

namespace App\Tests\Web\Component;

use App\Infrastructure\Presentation\Web\Component\AccountSearch;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\AccountFactory;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

final class AccountSearchTest extends KernelTestCase
{
    use DatabaseResetTrait;
    use InteractsWithLiveComponents;

    public function testItFiltersAccountsLiveByNameAndStatus(): void
    {
        self::bootKernel();
        $factory = self::getContainer()->get(AccountFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($factory instanceof AccountFactory);
        $factory->create('admin@adess.test', 'Ada Admin', platformAdmin: true);
        $factory->create('lea@adess.test', 'Léa Bénévole', 'pending');
        $factory->create('marc@adess.test', 'Marc Membre');

        $component = $this->createLiveComponent(AccountSearch::class)->actingAs($factory->securityUser('admin@adess.test'));
        self::assertStringContainsString('Léa Bénévole', $component->render()->toString());
        self::assertStringContainsString('Marc Membre', $component->render()->toString());

        $component->set('query', 'léa');
        self::assertStringContainsString('Léa Bénévole', $component->render()->toString());
        self::assertStringNotContainsString('Marc Membre', $component->render()->toString());

        $component->set('query', '')->set('status', 'active');
        self::assertStringContainsString('Marc Membre', $component->render()->toString());
        self::assertStringNotContainsString('Léa Bénévole', $component->render()->toString());
    }
}
