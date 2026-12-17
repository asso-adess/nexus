<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Activation;

use App\Domain\ValueObject\Activation\Component;
use App\Infrastructure\Activation\Environment\EnvironmentComponentAccess;
use PHPUnit\Framework\TestCase;

final class EnvironmentComponentAccessTest extends TestCase
{
    public function testGlobalCrisisOpensOnlyForAnIsolatedDemonstration(): void
    {
        self::assertTrue(new EnvironmentComponentAccess('demonstration')->isOpen(Component::GlobalCrisis));
        foreach (['closed', '', 'open', 'production', 'Demonstration'] as $value) {
            self::assertFalse(new EnvironmentComponentAccess($value)->isOpen(Component::GlobalCrisis), $value);
        }
    }
}
