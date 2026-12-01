<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Exercise;
use App\Domain\Entity\ExerciseParticipant;
use App\Domain\Exception\Exercise\AlreadyRegisteredException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\ValueObject\Exercise\ExerciseId;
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
}
