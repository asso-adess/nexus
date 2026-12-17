<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Account;
use App\Domain\Exception\Account\AccountAlreadyExistsException;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\AccountStatus;
use App\Domain\ValueObject\Shared\EmailAddress;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineAccountRepository implements AccountRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Account $account): void
    {
        try {
            $this->entityManager->persist($account);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw AccountAlreadyExistsException::withEmail();
        }
    }

    public function get(AccountId $id): Account
    {
        return $this->entityManager->find(Account::class, $id->value()) ?? throw AccountNotFoundException::withId($id->value());
    }

    public function findByEmail(EmailAddress $email): ?Account
    {
        return $this->entityManager->getRepository(Account::class)->findOneBy(['email' => $email]);
    }

    public function search(?AccountStatus $status = null, ?string $search = null, int $limit = 100): array
    {
        $qb = $this->entityManager->createQueryBuilder()->select('a')->from(Account::class, 'a');
        if (null !== $status) {
            $qb->andWhere('a.status = :status')->setParameter('status', $status->value);
        }
        if (null !== $search && '' !== trim($search)) {
            $qb->andWhere('LOWER(a.displayName) LIKE :search OR a.email LIKE :search')
                ->setParameter('search', '%'.mb_strtolower(trim($search)).'%');
        }
        /** @var list<Account> $accounts */
        $accounts = $qb->orderBy('a.createdAt', 'DESC')->addOrderBy('a.id', 'ASC')->setMaxResults($limit)->getQuery()->getResult();

        return $accounts;
    }

    public function countByStatus(AccountStatus $status): int
    {
        $count = $this->entityManager->createQueryBuilder()->select('COUNT(a.id)')->from(Account::class, 'a')
            ->where('a.status = :status')->setParameter('status', $status->value)
            ->getQuery()->getSingleScalarResult();

        return is_numeric($count) ? (int) $count : 0;
    }
}
