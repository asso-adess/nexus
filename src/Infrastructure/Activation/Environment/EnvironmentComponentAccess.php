<?php

declare(strict_types=1);

namespace App\Infrastructure\Activation\Environment;

use App\Domain\Port\Activation\ComponentAccessInterface;
use App\Domain\ValueObject\Activation\Component;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Access to the components from the environment. GLOBAL_CRISIS_ACCESS is "closed" by default;
 * only "demonstration" opens it, in an isolated environment holding fictitious data only. Any
 * other value keeps it closed.
 */
final readonly class EnvironmentComponentAccess implements ComponentAccessInterface
{
    public function __construct(
        #[Autowire('%env(GLOBAL_CRISIS_ACCESS)%')]
        private string $globalCrisis,
    ) {}

    public function isOpen(Component $component): bool
    {
        return match ($component) {
            Component::GlobalCrisis => 'demonstration' === $this->globalCrisis,
        };
    }
}
