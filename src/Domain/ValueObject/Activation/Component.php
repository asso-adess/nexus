<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Activation;

/**
 * Components of the ecosystem whose real access depends on a decision, independently of their
 * development: developed and tested, they may stay closed until the conditions are met.
 */
enum Component: string
{
    /** Closed until member organisations, their habilitated representatives and their spaces are operational and validated. */
    case GlobalCrisis = 'global_crisis';
}
