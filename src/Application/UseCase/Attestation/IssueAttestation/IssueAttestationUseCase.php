<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\IssueAttestation;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Attestation;
use App\Domain\Entity\Contribution;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Attestation\NothingToAttestException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Skill\SkillNotFoundException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Identity\VerificationCodeGeneratorInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\AttestationRepositoryInterface;
use App\Domain\Port\Repository\ContributionRepositoryInterface;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Attestation\AttestationDetails;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Attestation\AttestationId;
use App\Domain\ValueObject\Contribution\ContributionStatus;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An administrator of a structure issues an attestation to one of its members, certifying the
 * time validated in this structure and the member's verified skills.
 *
 * @implements UseCaseInterface<IssueAttestationRequest, IssueAttestationResponse>
 */
final readonly class IssueAttestationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private AccountRepositoryInterface $accounts,
        private HabilitationRepositoryInterface $habilitations,
        private ContributionRepositoryInterface $contributions,
        private SkillRepositoryInterface $skills,
        private AttestationRepositoryInterface $attestations,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private VerificationCodeGeneratorInterface $codes,
        private ClockInterface $clock,
    ) {}

    /**
     * @param IssueAttestationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     * @throws NothingToAttestException
     * @throws SkillNotFoundException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): IssueAttestationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Admin);
        try {
            $holder = $this->accounts->get(AccountId::make($request->accountId));
        } catch (InvalidValueException) {
            throw AccountNotFoundException::withId($request->accountId);
        }
        if (null === $this->habilitations->find($holder->id(), $structure->id())) {
            throw NothingToAttestException::notAMember();
        }
        $minutes = array_sum(array_map(
            static fn (Contribution $contribution): int => $contribution->structureId()->equals($structure->id()) ? $contribution->duration()->minutes() : 0,
            $this->contributions->ofAccount($holder->id(), ContributionStatus::Validated),
        ));
        if (0 === $minutes) {
            throw NothingToAttestException::noValidatedTime();
        }
        $skills = [];
        foreach ($this->skills->skillsOf($holder->id()) as $memberSkill) {
            if ($memberSkill->isVerified()) {
                $skills[] = $this->skills->getSkill($memberSkill->skillId())->code()->value();
            }
        }

        $attestation = new Attestation(AttestationId::make($this->idGenerator->generate()), $this->codes->generate(), $holder->id(), $structure->id(), $holder->displayName(), $structure->name(), $minutes, new SlugList($skills), $actor->id(), $this->clock->now());
        $this->attestations->save($attestation);

        return new IssueAttestationResponse(AttestationDetails::of($attestation));
    }
}
