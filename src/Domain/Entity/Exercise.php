<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Exercise\ExerciseClosedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\ExerciseParticipantId;
use App\Domain\ValueObject\Exercise\ExerciseStatus;
use App\Domain\ValueObject\Exercise\InjectId;
use App\Domain\ValueObject\Exercise\InjectOffset;
use App\Domain\ValueObject\Exercise\LessonId;
use App\Domain\ValueObject\Exercise\LessonKind;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A crisis simulation exercise planned by a structure: a scenario played on a given day by
 * registered participants. Its status is the marking of the "exercise" workflow.
 */
final class Exercise
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private ExerciseStatus $status = ExerciseStatus::Planned;

    private ?\DateTimeImmutable $startedAt = null;

    private ?\DateTimeImmutable $finishedAt = null;

    public function __construct(
        private ExerciseId $id,
        private StructureId $structureId,
        private Label $title,
        private Text $scenario,
        private Day $scheduledOn,
        private AccountId $plannedBy,
        private \DateTimeImmutable $createdAt,
    ) {}

    /**
     * @throws ExerciseClosedException
     */
    public function register(ExerciseParticipantId $participantId, AccountId $accountId, \DateTimeImmutable $now): ExerciseParticipant
    {
        if (ExerciseStatus::Finished === $this->status) {
            throw ExerciseClosedException::finished();
        }

        return new ExerciseParticipant($participantId, $this->id, $accountId, $now);
    }

    /**
     * Schedules an inject of the scenario, while the exercise is not finished.
     *
     * @throws ExerciseClosedException
     */
    public function scheduleInject(InjectId $injectId, Label $title, Text $message, InjectOffset $offset): Inject
    {
        if (ExerciseStatus::Finished === $this->status) {
            throw ExerciseClosedException::finished();
        }

        return new Inject($injectId, $this->id, $title, $message, $offset);
    }

    /**
     * Releases an inject to the players, while the exercise is running.
     *
     * @throws ExerciseClosedException
     */
    public function release(Inject $inject, \DateTimeImmutable $now): void
    {
        if (ExerciseStatus::Running !== $this->status) {
            throw ExerciseClosedException::notRunning();
        }
        $inject->release($now);
    }

    /**
     * Records a lesson of the after-action review, once the exercise is finished.
     *
     * @throws ExerciseClosedException
     */
    public function learn(LessonId $lessonId, LessonKind $kind, Text $content, AccountId $authorId, \DateTimeImmutable $now): Lesson
    {
        if (ExerciseStatus::Finished !== $this->status) {
            throw ExerciseClosedException::notFinished();
        }

        return new Lesson($lessonId, $this->id, $kind, $content, $authorId, $now);
    }

    /**
     * Records when the exercise started or finished, after a workflow transition.
     */
    public function recordConduct(\DateTimeImmutable $now): void
    {
        if (ExerciseStatus::Running === $this->status) {
            $this->startedAt ??= $now;
        }
        if (ExerciseStatus::Finished === $this->status) {
            $this->finishedAt ??= $now;
        }
    }

    public function startedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function finishedAt(): ?\DateTimeImmutable
    {
        return $this->finishedAt;
    }

    public function id(): ExerciseId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function scenario(): Text
    {
        return $this->scenario;
    }

    public function scheduledOn(): Day
    {
        return $this->scheduledOn;
    }

    public function plannedBy(): AccountId
    {
        return $this->plannedBy;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * Workflow marking (method marking store).
     */
    public function getStatus(): ExerciseStatus
    {
        return $this->status;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function setStatus(ExerciseStatus $status, array $context = []): void
    {
        $this->status = $status;
    }

    public function status(): ExerciseStatus
    {
        return $this->status;
    }
}
