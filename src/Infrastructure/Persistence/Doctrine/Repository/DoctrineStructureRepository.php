<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Structure;
use App\Domain\Exception\Structure\StructureAlreadyExistsException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Structure\StructureType;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineStructureRepository implements StructureRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Structure $structure): void
    {
        try {
            $this->entityManager->persist($structure);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw StructureAlreadyExistsException::withCode($structure->code()->value());
        }
    }

    public function get(StructureId $id): Structure
    {
        return $this->entityManager->find(Structure::class, $id->value()) ?? throw StructureNotFoundException::withId($id->value());
    }

    public function getByCode(StructureCode $code): Structure
    {
        return $this->entityManager->getRepository(Structure::class)->findOneBy(['code' => $code])
            ?? throw StructureNotFoundException::withCode($code->value());
    }

    public function findInternational(): ?Structure
    {
        return $this->entityManager->getRepository(Structure::class)->findOneBy(['type' => StructureType::International]);
    }

    public function all(): array
    {
        /** @var list<Structure> $structures */
        $structures = $this->entityManager->createQueryBuilder()
            ->select('s')->from(Structure::class, 's')
            ->orderBy('s.type', 'ASC')->addOrderBy('s.code', 'ASC')
            ->getQuery()->getResult();

        return $structures;
    }
}
