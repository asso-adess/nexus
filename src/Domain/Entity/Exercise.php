<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Exercise\ExerciseClosedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\ExerciseParticipantId;
use App\Domain\ValueObject\Exercise\ExerciseStatus;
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
    private ExerciseStatus $status = ExerciseStatus::Planned;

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
