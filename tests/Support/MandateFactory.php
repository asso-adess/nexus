<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Domain\Entity\Delegation;
use App\Domain\Entity\Mandate;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\MandateRepositoryInterface;
use App\Domain\ValueObject\Mandate\DelegationId;
use App\Domain\ValueObject\Mandate\MandateBasis;
use App\Domain\ValueObject\Mandate\MandateFunction;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Mandate\Power;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Structure\StructureId;
use Symfony\Component\Uid\Uuid;

/**
 * Records a mandate or a delegation in force, without going through an administrator, for API
 * tests and Behat scenarios. The proofs are fictitious.
 */
final readonly class MandateFactory
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private MandateRepositoryInterface $mandates,
    ) {}

    /**
     * @return string the mandate id
     */
    public function record(string $email, string $structureId, string $function = 'president', string $basis = 'acts_in_force'): string
    {
        $account = $this->accounts->findByEmail(new EmailAddress($email)) ?? throw new \LogicException('Unknown account.');
        $now = new \DateTimeImmutable();
        $mandate = Mandate::record(MandateId::make(Uuid::v7()->toRfc4122()), $account->id(), StructureId::make($structureId), MandateFunction::from($function), MandateBasis::from($basis), new Label('PV fictif de désignation'), Day::of($now->modify('-30 days')), Day::of($now->modify('+365 days')), true, $account->id(), $now);
        $this->mandates->save($mandate);

        return $mandate->id()->value();
    }

    /**
     * @return string the delegation id
     */
    public function delegate(string $mandateId, string $delegateEmail, string $power): string
    {
        $delegate = $this->accounts->findByEmail(new EmailAddress($delegateEmail)) ?? throw new \LogicException('Unknown account.');
        $now = new \DateTimeImmutable();
        $delegation = Delegation::grant(DelegationId::make(Uuid::v7()->toRfc4122()), $this->mandates->get(MandateId::make($mandateId)), $delegate->id(), Power::from($power), new Label('Objet fictif'), new Label('Délégation fictive'), Day::of($now), Day::of($now->modify('+30 days')), $now);
        $this->mandates->saveDelegation($delegation);

        return $delegation->id()->value();
    }
}
