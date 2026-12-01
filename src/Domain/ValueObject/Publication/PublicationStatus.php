<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Publication;

/**
 * Places of the "publication" workflow (config/packages/workflow.yaml).
 */
enum PublicationStatus: string
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Unpublished = 'unpublished';
}
