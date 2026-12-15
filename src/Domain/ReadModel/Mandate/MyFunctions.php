<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mandate;

/**
 * The functions a person holds and the delegations they received, in every structure.
 */
final readonly class MyFunctions
{
    /**
     * @param list<MandateDetails>    $mandates                    those not ended nor expired
     * @param list<DelegationDetails> $delegations                 those in force or upcoming
     * @param bool                    $decidesExceptionalAccesses whether the person approves exceptional accesses somewhere today
     */
    public function __construct(
        public array $mandates,
        public array $delegations,
        public bool $decidesExceptionalAccesses,
    ) {}
}
