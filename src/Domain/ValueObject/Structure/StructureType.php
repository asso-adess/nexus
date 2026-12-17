<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Structure;

/**
 * ADESS International keeps the network consistent; national associations are
 * legally autonomous and attached to it.
 */
enum StructureType: string
{
    case International = 'international';
    case National = 'national';
}
