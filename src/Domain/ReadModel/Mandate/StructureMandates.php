<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mandate;

/**
 * The functions held in a structure and the delegations given from them, as the reader may see them.
 */
final readonly class StructureMandates
{
    /**
     * @param list<MandateDetails>    $mandates
     * @param list<DelegationDetails> $delegations
     * @param bool                    $canRecord      the reader records and ends mandates (administrative right)
     * @param list<string>            $delegablePowers the powers the reader holds by mandate and may delegate
     */
    public function __construct(
        public array $mandates,
        public array $delegations,
        public bool $canRecord,
        public array $delegablePowers,
    ) {}
}
