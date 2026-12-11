<?php

declare(strict_types=1);

namespace App\Domain\Port\Activation;

use App\Domain\ValueObject\Activation\Component;

/**
 * Whether a component is open in this environment. Development and tests do not open it:
 * only a deliberate setting of the environment does (an isolated demonstration with fictitious
 * data, or a recorded activation decision).
 */
interface ComponentAccessInterface
{
    public function isOpen(Component $component): bool;
}
