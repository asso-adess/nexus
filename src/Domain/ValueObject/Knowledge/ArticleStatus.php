<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Knowledge;

/**
 * Qualification of an article (workflow "knowledge_article"): only validated articles are
 * read beyond their author and the coordinators of their structure.
 */
enum ArticleStatus: string
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case Validated = 'validated';
    case Archived = 'archived';
}
