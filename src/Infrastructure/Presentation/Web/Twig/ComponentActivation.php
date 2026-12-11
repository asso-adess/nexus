<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Twig;

use App\Domain\Port\Activation\ComponentAccessInterface;
use App\Domain\ValueObject\Activation\Component;
use Twig\Attribute\AsTwigFunction;

/**
 * Lets pages hide the links to a closed component (issue #97): a closed component is not
 * offered in the menus; a direct access is still refused by its use cases.
 */
final readonly class ComponentActivation
{
    public function __construct(
        private ComponentAccessInterface $components,
    ) {}

    /**
     * component_open('global_crisis'): whether the component is open in this environment.
     */
    #[AsTwigFunction('component_open')]
    public function isOpen(string $component): bool
    {
        $known = Component::tryFrom($component);

        return null !== $known && $this->components->isOpen($known);
    }
}
