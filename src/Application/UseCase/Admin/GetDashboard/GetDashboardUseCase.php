<?php

declare(strict_types=1);

namespace App\Application\UseCase\Admin\GetDashboard;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Admin\AdminDashboard;
use App\Domain\ValueObject\Account\AccountStatus;

/**
 * @implements UseCaseInterface<GetDashboardRequest, GetDashboardResponse>
 */
final readonly class GetDashboardUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AccountRepositoryInterface $accounts,
        private StructureRepositoryInterface $structures,
        private SkillRepositoryInterface $skills,
    ) {}

    /**
     * @param GetDashboardRequest $request
     *
     * @throws ActionNotAllowedException
     */
    public function execute(UseCaseRequestInterface $request): GetDashboardResponse
    {
        $this->accessControl->platformAdmin($request->actorId);
        $structures = $this->structures->all();

        return new GetDashboardResponse(new AdminDashboard(
            $this->accounts->countByStatus(AccountStatus::Pending),
            $this->accounts->countByStatus(AccountStatus::Active),
            $this->accounts->countByStatus(AccountStatus::Suspended),
            \count($structures),
            \count(array_filter($structures, static fn (Structure $structure): bool => !$structure->isInternational())),
            \count($this->skills->allSkills()),
        ));
    }
}
