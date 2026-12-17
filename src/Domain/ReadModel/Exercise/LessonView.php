<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Exercise;

use App\Domain\Entity\Lesson;

final readonly class LessonView
{
    public function __construct(
        public string $id,
        public string $kind,
        public string $content,
        public ?string $articleId,
    ) {}

    public static function of(Lesson $lesson): self
    {
        return new self($lesson->id()->value(), $lesson->kind()->value, $lesson->content()->value(), $lesson->articleId()?->value());
    }
}
