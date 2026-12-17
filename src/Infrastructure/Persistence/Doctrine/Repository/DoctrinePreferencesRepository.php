<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\MemberPreferences;
use App\Domain\Port\Repository\PreferencesRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrinePreferencesRepository implements PreferencesRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(MemberPreferences $preferences): void
    {
        $this->entityManager->persist($preferences);
        $this->entityManager->flush();
    }

    public function of(AccountId $accountId): MemberPreferences
    {
        return $this->entityManager->find(MemberPreferences::class, $accountId->value()) ?? MemberPreferences::defaults($accountId);
    }
}
