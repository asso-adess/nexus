<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Document\DocumentVersionId;

/**
 * @extends AbstractIdentifierType<DocumentVersionId>
 */
final class DocumentVersionIdType extends AbstractIdentifierType
{
    protected function create(string $value): DocumentVersionId
    {
        return DocumentVersionId::make($value);
    }
}
