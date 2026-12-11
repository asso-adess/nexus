<?php

declare(strict_types=1);

namespace App\Application\Service\Decision;

use App\Domain\Entity\DecisionRecord;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Decision\DecisionRecordDetails;

/**
 * Builds the read model of decisions with the names of the people and structures involved.
 */
final readonly class DecisionRecordPresenter
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private StructureRepositoryInterface $structures,
    ) {}

    /**
     * @param list<DecisionRecord> $records
     *
     * @return list<DecisionRecordDetails>
     *
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function presentAll(array $records): array
    {
        $accounts = [];
        $structures = [];
        $details = [];
        foreach ($records as $record) {
            $account = $accounts[$record->accountId()->value()] ??= $this->accounts->get($record->accountId());
            $decidedBy = $accounts[$record->decidedBy()->value()] ??= $this->accounts->get($record->decidedBy());
            $structureId = $record->structureId();
            $structure = null === $structureId ? null : ($structures[$structureId->value()] ??= $this->structures->get($structureId));
            $details[] = DecisionRecordDetails::of($record, $account, $structure, $decidedBy);
        }

        return $details;
    }
}
