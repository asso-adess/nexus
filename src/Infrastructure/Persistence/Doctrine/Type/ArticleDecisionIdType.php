<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Knowledge\ArticleDecisionId;

/**
 * @extends AbstractIdentifierType<ArticleDecisionId>
 */
final class ArticleDecisionIdType extends AbstractIdentifierType
{
    protected function create(string $value): ArticleDecisionId
    {
        return ArticleDecisionId::make($value);
    }
}
