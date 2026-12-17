<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account;

use App\Domain\ReadModel\Account\AccountDetails;

final readonly class AccountOutput
{
    public function __construct(
        public string $id,
        public string $email,
        public string $displayName,
        public string $status,
        public bool $platformAdmin,
        public string $preferredLanguage,
        public string $createdAt,
        public bool $secondFactor = false,
    ) {}

    public static function fromReadModel(AccountDetails $account): self
    {
        return new self($account->id, $account->email, $account->displayName, $account->status, $account->platformAdmin, $account->preferredLanguage, $account->createdAt->format(\DATE_ATOM), $account->secondFactor);
    }
}
