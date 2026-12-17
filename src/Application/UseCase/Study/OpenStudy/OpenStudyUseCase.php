<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\OpenStudy;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Study\StudyAccess;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Study;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\Port\Repository\StudyRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Study\StudyId;

/**
 * A coordinator opens a study of their structure and leads it.
 *
 * @implements UseCaseInterface<OpenStudyRequest, OpenStudyResponse>
 */
final readonly class OpenStudyUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StudyAccess $studyAccess,
        private StructureRepositoryInterface $structures,
        private StudyRepositoryInterface $studies,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param OpenStudyRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): OpenStudyResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Coordinator);
        $study = new Study(StudyId::make($this->idGenerator->generate()), $structure->id(), $actor->id(), new Label($request->title, 160), new Text($request->problem, 5000), $this->clock->now());
        $this->studies->save($study);

        return new OpenStudyResponse($this->studyAccess->present($actor, $study));
    }
}
