<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Mission;
use App\Domain\Entity\Participation;
use App\Domain\Exception\Mission\AlreadyParticipatingException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mission\MissionId;
use App\Domain\ValueObject\Mission\ParticipationStatus;
use App\Domain\ValueObject\Project\ProjectId;
use App\Domain\ValueObject\Shared\Day;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineMissionRepository implements MissionRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Mission $mission): void
    {
        $this->entityManager->persist($mission);
        $this->entityManager->flush();
    }

    public function get(MissionId $id): Mission
    {
        return $this->entityManager->find(Mission::class, $id->value()) ?? throw MissionNotFoundException::withId($id->value());
    }

    public function ofProject(ProjectId $projectId): array
    {
        return $this->entityManager->getRepository(Mission::class)->findBy(['projectId' => $projectId], ['dueOn' => 'ASC']);
    }

    public function dueBetween(Day $from, Day $to): array
    {
        /** @var list<Mission> */
        return $this->entityManager->createQueryBuilder()
            ->select('m')
            ->from(Mission::class, 'm')
            ->where('m.dueOn >= :from')
            ->andWhere('m.dueOn <= :to')
            ->setParameter('from', $from->value())
            ->setParameter('to', $to->value())
            ->orderBy('m.dueOn', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function saveParticipation(Participation $participation): void
    {
        try {
            $this->entityManager->persist($participation);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw AlreadyParticipatingException::create();
        }
    }

    public function findParticipation(MissionId $missionId, AccountId $accountId): ?Participation
    {
        return $this->entityManager->getRepository(Participation::class)->findOneBy(['missionId' => $missionId, 'accountId' => $accountId]);
    }

    public function participationsOf(MissionId $missionId): array
    {
        return $this->entityManager->getRepository(Participation::class)->findBy(['missionId' => $missionId], ['createdAt' => 'ASC']);
    }

    public function assignedTo(AccountId $accountId): array
    {
        /** @var list<Mission> */
        return $this->entityManager->createQueryBuilder()
            ->select('m')
            ->from(Mission::class, 'm')
            ->innerJoin(Participation::class, 'p', 'WITH', 'p.missionId = m.id')
            ->where('p.accountId = :account')
            ->andWhere('p.status = :assigned')
            ->setParameter('account', $accountId->value())
            ->setParameter('assigned', ParticipationStatus::Assigned->value)
            ->orderBy('m.dueOn', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
