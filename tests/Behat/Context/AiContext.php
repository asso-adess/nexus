<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Domain\Entity\AiBudget;
use App\Domain\Port\Repository\AiUsageRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Structure\StructureId;
use App\Tests\Support\FakeLanguageModel;
use Behat\Behat\Context\Context;
use Behat\Hook\BeforeScenario;
use Behat\Step\Given;

/**
 * AI is disabled in every scenario unless it says otherwise (like the platform's default), and
 * structures have no AI budget until one is granted.
 */
final readonly class AiContext implements Context
{
    public function __construct(
        private ApiContext $api,
        private AiUsageRepositoryInterface $usages,
    ) {}

    #[BeforeScenario]
    public function disableAi(): void
    {
        FakeLanguageModel::enable(false);
    }

    #[Given('l\'assistant IA est activé')]
    public function enableAi(): void
    {
        FakeLanguageModel::enable();
    }

    /**
     * A monthly budget, with AI processing activated for the structure.
     */
    #[Given('la structure :code dispose d\'un budget IA de :units unités')]
    public function grantBudget(string $code, int $units): void
    {
        $structureId = StructureId::make($this->api->interpolate('{structure_'.str_replace('-', '_', $code).'}'));
        $budget = new AiBudget($structureId, new UsageUnits($units), AccountId::make('00000000-0000-7000-8000-000000000000'), new \DateTimeImmutable());
        $budget->switch(true, AccountId::make('00000000-0000-7000-8000-000000000000'), new \DateTimeImmutable());
        $this->usages->saveBudget($budget);
    }
}
