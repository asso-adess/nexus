<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Preference;

enum DigestFrequency: string
{
    case Never = 'never';
    case Daily = 'daily';
    case Weekly = 'weekly';

    /**
     * Minimum time between two digests, null when no digest is sent.
     */
    public function interval(): ?\DateInterval
    {
        return match ($this) {
            self::Never => null,
            self::Daily => new \DateInterval('P1D'),
            self::Weekly => new \DateInterval('P7D'),
        };
    }
}
