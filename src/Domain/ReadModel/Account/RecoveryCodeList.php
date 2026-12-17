<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Account;

/**
 * The single-use recovery codes, shown once at activation: only their fingerprints are kept.
 */
final readonly class RecoveryCodeList
{
    /**
     * @param list<string> $codes
     */
    public function __construct(
        public array $codes,
    ) {}
}
