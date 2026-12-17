<?php

declare(strict_types=1);

namespace App\Infrastructure\Clock\Symfony;

use App\Domain\Port\Clock\ClockInterface;
use Symfony\Component\Clock\Clock;

/**
 * Reads the global Symfony clock, which tests replace with a MockClock.
 */
final readonly class SymfonyClock implements ClockInterface
{
    public function now(): \DateTimeImmutable
    {
        return Clock::get()->withTimeZone('UTC')->now();
    }
}
