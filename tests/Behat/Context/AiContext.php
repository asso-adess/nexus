<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Tests\Support\FakeLanguageModel;
use Behat\Behat\Context\Context;
use Behat\Hook\BeforeScenario;
use Behat\Step\Given;

/**
 * AI is disabled in every scenario unless it says otherwise (like the platform's default).
 */
final readonly class AiContext implements Context
{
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
}
