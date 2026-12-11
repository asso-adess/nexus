<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Domain\ValueObject\Activation\Component;
use App\Tests\Support\FakeComponentAccess;
use Behat\Behat\Context\Context;
use Behat\Hook\BeforeScenario;
use Behat\Step\Given;

/**
 * Scenarios run as an isolated demonstration with fictitious data: components are open unless a
 * scenario closes one, as every real environment does by default.
 */
final readonly class ActivationContext implements Context
{
    #[BeforeScenario]
    public function openAll(): void
    {
        FakeComponentAccess::openAll();
    }

    #[Given('ADESS Global Crisis est fermé dans cet environnement')]
    public function closeGlobalCrisis(): void
    {
        FakeComponentAccess::close(Component::GlobalCrisis);
    }
}
