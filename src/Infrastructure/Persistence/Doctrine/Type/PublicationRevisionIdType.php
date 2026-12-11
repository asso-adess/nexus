<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Publication\PublicationRevisionId;

/**
 * @extends AbstractIdentifierType<PublicationRevisionId>
 */
final class PublicationRevisionIdType extends AbstractIdentifierType
{
    protected function create(string $value): PublicationRevisionId
    {
        return PublicationRevisionId::make($value);
    }
}
