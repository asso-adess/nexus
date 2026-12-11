<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Account;

use App\Domain\Entity\Account;

final readonly class AccountDetails
{
    public function __construct(
        public string $id,
        public string $email,
        public string $displayName,
        public string $status,
        public bool $platformAdmin,
        public string $preferredLanguage,
        public \DateTimeImmutable $createdAt,
        public bool $secondFactor = false,
    ) {}

    public static function fromAccount(Account $account): self
    {
        return new self(
            $account->id()->value(),
            $account->email()->value(),
            $account->displayName()->value(),
            $account->status()->value,
            $account->isPlatformAdmin(),
            $account->preferredLanguage()->value(),
            $account->createdAt(),
            $account->hasSecondFactor(),
        );
    }
}
