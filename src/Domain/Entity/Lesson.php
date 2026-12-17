<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Exercise\LessonAlreadyCapitalisedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\LessonId;
use App\Domain\ValueObject\Exercise\LessonKind;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Text;

/**
 * A lesson of the after-action review (RETEX) of a finished exercise (created by Exercise::learn()).
 * Capitalisation is selective: a coordinator turns some lessons into knowledge articles.
 */
final class Lesson
{
    private ?KnowledgeArticleId $articleId = null;

    public function __construct(
        private LessonId $id,
        private ExerciseId $exerciseId,
        private LessonKind $kind,
        private Text $content,
        private AccountId $authorId,
        private \DateTimeImmutable $createdAt,
    ) {}

    /**
     * @throws LessonAlreadyCapitalisedException
     */
    public function capitaliseAs(KnowledgeArticleId $articleId): void
    {
        if (null !== $this->articleId) {
            throw LessonAlreadyCapitalisedException::create();
        }
        $this->articleId = $articleId;
    }

    public function id(): LessonId
    {
        return $this->id;
    }

    public function exerciseId(): ExerciseId
    {
        return $this->exerciseId;
    }

    public function kind(): LessonKind
    {
        return $this->kind;
    }

    public function content(): Text
    {
        return $this->content;
    }

    public function authorId(): AccountId
    {
        return $this->authorId;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function articleId(): ?KnowledgeArticleId
    {
        return $this->articleId;
    }
}
