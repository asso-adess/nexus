<?php

declare(strict_types=1);

namespace App\Application\Service\Security;

use App\Domain\Entity\Habilitation;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Habilitation\HabilitationDetails;

/**
 * Builds the read model of a habilitation with the names of its account and structure.
 */
final readonly class HabilitationPresenter
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private StructureRepositoryInterface $structures,
    ) {}

    /**
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function present(Habilitation $habilitation): HabilitationDetails
    {
        return HabilitationDetails::of($habilitation, $this->accounts->get($habilitation->accountId()), $this->structures->get($habilitation->structureId()));
    }

    /**
     * @param list<Habilitation> $habilitations
     *
     * @return list<HabilitationDetails>
     *
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function presentAll(array $habilitations): array
    {
        return array_map($this->present(...), $habilitations);
    }
}
