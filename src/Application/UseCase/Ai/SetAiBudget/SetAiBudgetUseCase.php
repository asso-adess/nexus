<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\SetAiBudget;

use App\Application\Service\Ai\UsageReporter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\AiBudget;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\AiUsageRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A platform administrator sets the monthly AI budget of a structure.
 *
 * @implements UseCaseInterface<SetAiBudgetRequest, SetAiBudgetResponse>
 */
final readonly class SetAiBudgetUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private AiUsageRepositoryInterface $usages,
        private UsageReporter $reporter,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param SetAiBudgetRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): SetAiBudgetResponse
    {
        $actor = $this->accessControl->platformAdmin($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $units = new UsageUnits($request->monthlyUnits);
        $now = $this->clock->now();
        $budget = $this->usages->findBudget($structure->id());
        if (null === $budget) {
            $budget = new AiBudget($structure->id(), $units, $actor->id(), $now);
        } else {
            $budget->change($units, $actor->id(), $now);
        }
        $this->usages->saveBudget($budget);

        return new SetAiBudgetResponse($this->reporter->report($actor, $structure->id()));
    }
}
