<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\DecisionRecord;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The history of decisions: records are added, never changed nor removed.
 */
interface DecisionRecordRepositoryInterface
{
    public function add(DecisionRecord $record): void;

    /**
     * The decisions taken in a structure, most recent first.
     *
     * @return list<DecisionRecord>
     */
    public function ofStructure(StructureId $structureId): array;

    /**
     * The decisions about an account, in every structure and on the platform, most recent first.
     *
     * @return list<DecisionRecord>
     */
    public function ofAccount(AccountId $accountId): array;
}
