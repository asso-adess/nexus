<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Exercise;
use App\Domain\Entity\ExerciseParticipant;
use App\Domain\Exception\Exercise\AlreadyRegisteredException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Structure\StructureId;

interface ExerciseRepositoryInterface
{
    public function save(Exercise $exercise): void;

    /**
     * @throws ExerciseNotFoundException
     */
    public function get(ExerciseId $id): Exercise;

    /**
     * Exercises of a structure, the most recent date first.
     *
     * @return list<Exercise>
     */
    public function ofStructure(StructureId $structureId): array;

    /**
     * @throws AlreadyRegisteredException
     */
    public function saveParticipant(ExerciseParticipant $participant): void;

    /**
     * @return list<ExerciseParticipant>
     */
    public function participantsOf(ExerciseId $exerciseId): array;
}
