<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Document\DocumentId;

/**
 * @extends AbstractIdentifierType<DocumentId>
 */
final class DocumentIdType extends AbstractIdentifierType
{
    protected function create(string $value): DocumentId
    {
        return DocumentId::make($value);
    }
}
