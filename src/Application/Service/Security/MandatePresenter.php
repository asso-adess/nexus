<?php

declare(strict_types=1);

namespace App\Application\Service\Security;

use App\Domain\Entity\Account;
use App\Domain\Entity\Delegation;
use App\Domain\Entity\Mandate;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\MandateRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Mandate\DelegationDetails;
use App\Domain\ReadModel\Mandate\MandateDetails;
use App\Domain\ReadModel\Mandate\StructureMandates;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Mandate\Power;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Builds the read models of mandates and delegations, with the names of the people involved.
 */
final readonly class MandatePresenter
{
    public function __construct(
        private MandateRepositoryInterface $mandates,
        private AccountRepositoryInterface $accounts,
        private StructureRepositoryInterface $structures,
        private AccessControl $accessControl,
        private CompetentAuthority $authority,
        private ClockInterface $clock,
    ) {}

    /**
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function mandate(Mandate $mandate): MandateDetails
    {
        return MandateDetails::of($mandate, $this->accounts->get($mandate->accountId()), $this->structures->get($mandate->structureId()), $this->clock->now());
    }

    /**
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function delegation(Delegation $delegation): DelegationDetails
    {
        $now = $this->clock->now();
        $status = $delegation->statusAt($now);
        if ('in_force' === $status && !$this->authority->isEffective($delegation, $now)) {
            $status = 'lapsed';
        }

        return DelegationDetails::of($delegation, $this->accounts->get($delegation->delegatorId()), $this->accounts->get($delegation->delegateId()), $this->structures->get($delegation->structureId()), $status);
    }

    /**
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function structure(Account $reader, StructureId $structureId): StructureMandates
    {
        $delegable = [];
        foreach (Power::cases() as $power) {
            if (null !== $this->authority->mandateGiving($reader, $structureId, $power)) {
                $delegable[] = $power->value;
            }
        }

        return new StructureMandates(
            array_map($this->mandate(...), $this->mandates->ofStructure($structureId)),
            array_map($this->delegation(...), $this->mandates->delegationsOfStructure($structureId)),
            $this->accessControl->hasAdministrativeRight($reader, $structureId, HabilitationRole::Admin),
            $delegable,
        );
    }
}
