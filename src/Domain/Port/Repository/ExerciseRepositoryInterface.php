<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Exercise;
use App\Domain\Entity\ExerciseParticipant;
use App\Domain\Entity\Inject;
use App\Domain\Entity\Lesson;
use App\Domain\Exception\Exercise\AlreadyRegisteredException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\Exercise\InjectNotFoundException;
use App\Domain\Exception\Exercise\LessonNotFoundException;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\InjectId;
use App\Domain\ValueObject\Exercise\LessonId;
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

    public function saveInject(Inject $inject): void;

    /**
     * @throws InjectNotFoundException
     */
    public function getInject(InjectId $id): Inject;

    /**
     * Injects of an exercise, in the order of the scenario.
     *
     * @return list<Inject>
     */
    public function injectsOf(ExerciseId $exerciseId): array;

    public function saveLesson(Lesson $lesson): void;

    /**
     * @throws LessonNotFoundException
     */
    public function getLesson(LessonId $id): Lesson;

    /**
     * @return list<Lesson>
     */
    public function lessonsOf(ExerciseId $exerciseId): array;
}
