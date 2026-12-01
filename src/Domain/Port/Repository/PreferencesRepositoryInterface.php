<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\MemberPreferences;
use App\Domain\ValueObject\Account\AccountId;

interface PreferencesRepositoryInterface
{
    public function save(MemberPreferences $preferences): void;

    /**
     * The member's preferences, or the defaults when they never set them.
     */
    public function of(AccountId $accountId): MemberPreferences;
}
