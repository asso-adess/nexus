<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\ExerciseParticipantId;

/**
 * A member registered to an exercise (created by Exercise::register()).
 */
final class ExerciseParticipant
{
    public function __construct(
        private ExerciseParticipantId $id,
        private ExerciseId $exerciseId,
        private AccountId $accountId,
        private \DateTimeImmutable $registeredAt,
    ) {}

    public function id(): ExerciseParticipantId
    {
        return $this->id;
    }

    public function exerciseId(): ExerciseId
    {
        return $this->exerciseId;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function registeredAt(): \DateTimeImmutable
    {
        return $this->registeredAt;
    }
}
