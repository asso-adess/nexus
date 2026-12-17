<?php

declare(strict_types=1);

namespace App\Domain\Port\Clock;

/**
 * The current time, in UTC. Use cases never call `new \DateTimeImmutable()`
 * directly, so time-based rules (deadlines, digests, budgets) can be tested.
 */
interface ClockInterface
{
    public function now(): \DateTimeImmutable;
}
