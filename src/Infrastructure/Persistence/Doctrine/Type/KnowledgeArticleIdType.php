<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;

/**
 * @extends AbstractIdentifierType<KnowledgeArticleId>
 */
final class KnowledgeArticleIdType extends AbstractIdentifierType
{
    protected function create(string $value): KnowledgeArticleId
    {
        return KnowledgeArticleId::make($value);
    }
}
