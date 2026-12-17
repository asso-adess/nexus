<?php

declare(strict_types=1);

namespace App\Application\UseCase\Membership\ListApplications;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\MembershipApplication;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\MembershipApplicationRepositoryInterface;
use App\Domain\ReadModel\Membership\MembershipApplicationDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Membership\ApplicationStatus;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Applications to a structure, for its administrators.
 *
 * @implements UseCaseInterface<ListApplicationsRequest, ListApplicationsResponse>
 */
final readonly class ListApplicationsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AccountRepositoryInterface $accounts,
        private MembershipApplicationRepositoryInterface $applications,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListApplicationsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): ListApplicationsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structureId = StructureId::make($request->structureId, $this->idValidator);
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structureId, HabilitationRole::Admin);
        $status = null === $request->status ? null : (ApplicationStatus::tryFrom($request->status) ?? throw new InvalidValueException('Unknown application status.'));

        return new ListApplicationsResponse(array_map(
            fn (MembershipApplication $application): MembershipApplicationDetails => MembershipApplicationDetails::of($application, $this->accounts->get($application->accountId())),
            $this->applications->ofStructure($structureId, $status),
        ));
    }
}
