<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\AddStudyContributor;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Study\StudyAccess;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\StudyContributor;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Study\AlreadyContributorException;
use App\Domain\Exception\Study\InvalidStudyException;
use App\Domain\Exception\Study\NotInvolvedInStudyException;
use App\Domain\Exception\Study\StudyNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\StudyRepositoryInterface;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Study\StudyContributorId;

/**
 * The lead of a study (or an administrator of its structure) invites a member of the structure
 * to contribute.
 *
 * @implements UseCaseInterface<AddStudyContributorRequest, AddStudyContributorResponse>
 */
final readonly class AddStudyContributorUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StudyAccess $studyAccess,
        private StudyRepositoryInterface $studies,
        private AccountRepositoryInterface $accounts,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param AddStudyContributorRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StudyNotFoundException
     * @throws NotInvolvedInStudyException
     * @throws InvalidStudyException
     * @throws AlreadyContributorException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): AddStudyContributorResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $study = $this->studyAccess->load($actor, $request->studyId);
        if (!$this->studyAccess->manages($actor, $study)) {
            throw NotInvolvedInStudyException::leadOnly();
        }
        try {
            $member = $this->accounts->findByEmail(new EmailAddress($request->email));
        } catch (InvalidValueException) {
            $member = null;
        }
        if (null === $member || !$member->isActive() || $study->isLedBy($member->id()) || !$this->accessControl->has($member, $study->structureId(), HabilitationRole::Member)) {
            throw InvalidStudyException::notAMember();
        }
        $now = $this->clock->now();
        $this->studies->saveContributor(new StudyContributor(StudyContributorId::make($this->idGenerator->generate()), $study->id(), $member->id(), $now));
        $study->touch($now);
        $this->studies->save($study);

        return new AddStudyContributorResponse($this->studyAccess->present($actor, $study));
    }
}
