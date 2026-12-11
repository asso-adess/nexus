<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\SwitchAi;

use App\Application\Service\Ai\UsageReporter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\AiBudget;
use App\Domain\Entity\AiUsage;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\AiUsageRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Ai\AiUsageId;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A platform administrator expressly activates, or deactivates, AI processing for a structure
 * (AI-03). A budget alone does not open it. Each switch is written in the AI usage log of the
 * structure (no unit used), with its author and date.
 *
 * @implements UseCaseInterface<SwitchAiRequest, SwitchAiResponse>
 */
final readonly class SwitchAiUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private AiUsageRepositoryInterface $usages,
        private UsageReporter $reporter,
        private IdValidatorInterface $idValidator,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
        private TransactionInterface $transaction,
    ) {}

    /**
     * @param SwitchAiRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): SwitchAiResponse
    {
        $actor = $this->accessControl->platformAdmin($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $now = $this->clock->now();
        $budget = $this->usages->findBudget($structure->id()) ?? new AiBudget($structure->id(), new UsageUnits(0), $actor->id(), $now);
        $budget->switch($request->enabled, $actor->id(), $now);
        $trace = new AiUsage(
            AiUsageId::make($this->idGenerator->generate()),
            $structure->id(),
            $actor->id(),
            new Slug($request->enabled ? 'activation' : 'deactivation'),
            new Label('platform', 120),
            new UsageUnits(0),
            $now,
        );
        $this->transaction->run(function () use ($budget, $trace): void {
            $this->usages->saveBudget($budget);
            $this->usages->log($trace);
        });

        return new SwitchAiResponse($this->reporter->report($actor, $structure->id()));
    }
}
