<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Attestation\AttestationId;

/**
 * @extends AbstractIdentifierType<AttestationId>
 */
final class AttestationIdType extends AbstractIdentifierType
{
    protected function create(string $value): AttestationId
    {
        return AttestationId::make($value);
    }
}
