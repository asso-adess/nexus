<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Study;

/**
 * Places of the "study" workflow.
 */
enum StudyStatus: string
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case Validated = 'validated';
    case Published = 'published';
}
