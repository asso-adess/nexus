<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Tests\Support\ConcurrentWriter;
use Behat\Behat\Context\Context;
use Behat\Hook\AfterScenario;
use Behat\Step\Given;

/**
 * Simultaneous operations (ADR 0024): another person saves the same record during the next
 * action of the scenario.
 */
final readonly class ConcurrencyContext implements Context
{
    #[Given('une autre personne enregistre la même fiche pendant ma prochaine action')]
    public function anotherPersonSavesTheSameRecord(): void
    {
        ConcurrentWriter::interfereWithNextWrite();
    }

    #[AfterScenario]
    public function disarm(): void
    {
        ConcurrentWriter::disarm();
    }
}
