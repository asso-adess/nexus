<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\RecordLesson;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RecordLessonRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $exerciseId,
        public string $kind,
        public string $content,
    ) {}
}
