<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Exercise;
use App\Domain\Entity\ExerciseParticipant;
use App\Domain\Entity\Inject;
use App\Domain\Entity\Lesson;
use App\Domain\Exception\Exercise\AlreadyRegisteredException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\Exercise\InjectNotFoundException;
use App\Domain\Exception\Exercise\LessonNotFoundException;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\InjectId;
use App\Domain\ValueObject\Exercise\LessonId;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineExerciseRepository implements ExerciseRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Exercise $exercise): void
    {
        $this->entityManager->persist($exercise);
        $this->entityManager->flush();
    }

    public function get(ExerciseId $id): Exercise
    {
        return $this->entityManager->find(Exercise::class, $id->value()) ?? throw ExerciseNotFoundException::withId($id->value());
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Exercise::class)->findBy(['structureId' => $structureId], ['scheduledOn' => 'DESC']);
    }

    public function saveParticipant(ExerciseParticipant $participant): void
    {
        try {
            $this->entityManager->persist($participant);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw AlreadyRegisteredException::create();
        }
    }

    public function participantsOf(ExerciseId $exerciseId): array
    {
        return $this->entityManager->getRepository(ExerciseParticipant::class)->findBy(['exerciseId' => $exerciseId], ['registeredAt' => 'ASC']);
    }

    public function saveInject(Inject $inject): void
    {
        $this->entityManager->persist($inject);
        $this->entityManager->flush();
    }

    public function getInject(InjectId $id): Inject
    {
        return $this->entityManager->find(Inject::class, $id->value()) ?? throw InjectNotFoundException::withId($id->value());
    }

    public function injectsOf(ExerciseId $exerciseId): array
    {
        return $this->entityManager->getRepository(Inject::class)->findBy(['exerciseId' => $exerciseId], ['offset' => 'ASC', 'title' => 'ASC']);
    }

    public function saveLesson(Lesson $lesson): void
    {
        $this->entityManager->persist($lesson);
        $this->entityManager->flush();
    }

    public function getLesson(LessonId $id): Lesson
    {
        return $this->entityManager->find(Lesson::class, $id->value()) ?? throw LessonNotFoundException::withId($id->value());
    }

    public function lessonsOf(ExerciseId $exerciseId): array
    {
        return $this->entityManager->getRepository(Lesson::class)->findBy(['exerciseId' => $exerciseId], ['createdAt' => 'ASC']);
    }
}
