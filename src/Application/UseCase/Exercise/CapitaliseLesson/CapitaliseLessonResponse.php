<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\CapitaliseLesson;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

final readonly class CapitaliseLessonResponse implements UseCaseResponseInterface
{
    public function __construct(
        public KnowledgeArticleDetails $readModel,
    ) {}
}
