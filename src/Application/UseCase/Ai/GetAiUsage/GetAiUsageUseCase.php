<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\GetAiUsage;

use App\Application\Service\Ai\UsageReporter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The AI budget and usage log of a structure, for its coordinators and the platform administrators.
 *
 * @implements UseCaseInterface<GetAiUsageRequest, GetAiUsageResponse>
 */
final readonly class GetAiUsageUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private UsageReporter $reporter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param GetAiUsageRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetAiUsageResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->requireAdministrativeRight($actor, $structure->id(), HabilitationRole::Coordinator);

        return new GetAiUsageResponse($this->reporter->report($actor, $structure->id()));
    }
}
