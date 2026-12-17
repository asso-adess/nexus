<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Publication\PublicationId;

/**
 * @extends AbstractIdentifierType<PublicationId>
 */
final class PublicationIdType extends AbstractIdentifierType
{
    protected function create(string $value): PublicationId
    {
        return PublicationId::make($value);
    }
}
