<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\ListPendingContributions;

use App\Application\Service\Contribution\ContributionPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\ContributionRepositoryInterface;
use App\Domain\ValueObject\Contribution\ContributionStatus;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Contributions waiting for review in a structure, for its coordinators.
 *
 * @implements UseCaseInterface<ListPendingContributionsRequest, ListPendingContributionsResponse>
 */
final readonly class ListPendingContributionsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ContributionRepositoryInterface $contributions,
        private ContributionPresenter $presenter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListPendingContributionsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws MissionNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListPendingContributionsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structureId = StructureId::make($request->structureId, $this->idValidator);
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structureId, HabilitationRole::Coordinator);

        return new ListPendingContributionsResponse(array_map($this->presenter->present(...), $this->contributions->ofStructure($structureId, ContributionStatus::Declared)));
    }
}
