<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Mandate;

/**
 * The texts a mandate rests on. Only the acts in force give powers; a mandate prepared on the
 * 2027 target texts is recorded to prepare and test them, and gives nothing until they are
 * adopted, in effect, and activated by a recorded decision.
 */
enum MandateBasis: string
{
    case ActsInForce = 'acts_in_force';
    case Target2027 = 'target_2027';
}
