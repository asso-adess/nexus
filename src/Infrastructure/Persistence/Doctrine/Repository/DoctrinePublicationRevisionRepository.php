<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\PublicationRevision;
use App\Domain\Exception\Publication\PublicationRevisionNotFoundException;
use App\Domain\Port\Repository\PublicationRevisionRepositoryInterface;
use App\Domain\ValueObject\Publication\PublicationId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrinePublicationRevisionRepository implements PublicationRevisionRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(PublicationRevision $revision): void
    {
        $this->entityManager->persist($revision);
        $this->entityManager->flush();
    }

    public function get(PublicationId $publicationId, int $number): PublicationRevision
    {
        return $this->entityManager->getRepository(PublicationRevision::class)->findOneBy(['publicationId' => $publicationId, 'number' => $number])
            ?? throw PublicationRevisionNotFoundException::withNumber($number);
    }

    public function ofPublication(PublicationId $publicationId): array
    {
        return $this->entityManager->getRepository(PublicationRevision::class)->findBy(['publicationId' => $publicationId], ['number' => 'DESC']);
    }

    public function lastNumber(PublicationId $publicationId): int
    {
        return (int) $this->entityManager->createQueryBuilder()
            ->select('COALESCE(MAX(r.number), 0)')
            ->from(PublicationRevision::class, 'r')
            ->where('r.publicationId = :publication')
            ->setParameter('publication', $publicationId->value())
            ->getQuery()
            ->getSingleScalarResult();
    }
}
