<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Attestation;

use App\Domain\ReadModel\Habilitation\HabilitationDetails;

/**
 * Attestations issued by a structure, and the members it can issue one to.
 */
final readonly class StructureAttestations
{
    /**
     * @param list<AttestationDetails>  $attestations
     * @param list<HabilitationDetails> $members
     */
    public function __construct(
        public array $attestations,
        public array $members,
    ) {}
}
