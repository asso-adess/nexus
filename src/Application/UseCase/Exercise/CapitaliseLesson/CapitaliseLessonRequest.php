<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\CapitaliseLesson;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class CapitaliseLessonRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $lessonId,
        public string $title,
        public string $level,
    ) {}
}
