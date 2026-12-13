<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Document\DocumentEventId;

/**
 * @extends AbstractIdentifierType<DocumentEventId>
 */
final class DocumentEventIdType extends AbstractIdentifierType
{
    protected function create(string $value): DocumentEventId
    {
        return DocumentEventId::make($value);
    }
}
