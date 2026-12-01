<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Exercise\ExerciseClosedException;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\InjectId;
use App\Domain\ValueObject\Exercise\InjectOffset;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;

/**
 * An event of the scenario sent to the players during the exercise (created by Exercise::scheduleInject()).
 */
final class Inject
{
    private ?\DateTimeImmutable $releasedAt = null;

    public function __construct(
        private InjectId $id,
        private ExerciseId $exerciseId,
        private Label $title,
        private Text $message,
        private InjectOffset $offset,
    ) {}

    /**
     * @throws ExerciseClosedException
     */
    public function release(\DateTimeImmutable $now): void
    {
        if (null !== $this->releasedAt) {
            throw ExerciseClosedException::alreadyReleased();
        }
        $this->releasedAt = $now;
    }

    public function id(): InjectId
    {
        return $this->id;
    }

    public function exerciseId(): ExerciseId
    {
        return $this->exerciseId;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function message(): Text
    {
        return $this->message;
    }

    public function offset(): InjectOffset
    {
        return $this->offset;
    }

    public function releasedAt(): ?\DateTimeImmutable
    {
        return $this->releasedAt;
    }

    public function isReleased(): bool
    {
        return null !== $this->releasedAt;
    }
}
