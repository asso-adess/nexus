<?php

declare(strict_types=1);

namespace App\Application\Service\Ai;

use App\Domain\Entity\AiUsage;
use App\Domain\Exception\Ai\AiBudgetExhaustedException;
use App\Domain\Exception\Ai\AiNotActivatedException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\AiUsageRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Ai\AiUsageId;
use App\Domain\ValueObject\Ai\Completion;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Meters AI usage against the monthly budget of each structure (ADR 0022).
 */
final readonly class UsageMeter
{
    public function __construct(
        private AiUsageRepositoryInterface $usages,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @return array{0: \DateTimeImmutable, 1: \DateTimeImmutable} the current calendar month [from, to[
     */
    public function currentMonth(): array
    {
        $from = $this->clock->now()->modify('first day of this month')->setTime(0, 0);

        return [$from, $from->modify('+1 month')];
    }

    public function usedThisMonth(StructureId $structureId): int
    {
        [$from, $to] = $this->currentMonth();

        return $this->usages->unitsUsed($structureId, $from, $to);
    }

    public function remaining(StructureId $structureId): int
    {
        return $this->usages->findBudget($structureId)?->remaining($this->usedThisMonth($structureId)) ?? 0;
    }

    /**
     * Below this many units left for the answer, a request is not worth sending.
     */
    public const int MINIMAL_ANSWER_UNITS = 20;

    /**
     * Checked before anything is sent (AI-03): AI processing must be activated for the structure,
     * and the budget left must cover the text sent ($inputUnits) plus a minimal answer. Returns
     * the units the answer may use, at most $wantedAnswer, so the request never exceeds the budget.
     *
     * @throws AiNotActivatedException
     * @throws AiBudgetExhaustedException
     */
    public function allowance(StructureId $structureId, int $inputUnits, int $wantedAnswer): int
    {
        $budget = $this->usages->findBudget($structureId);
        if (null === $budget || !$budget->isEnabled()) {
            throw AiNotActivatedException::forStructure();
        }
        $remaining = $budget->remaining($this->usedThisMonth($structureId));
        if ($remaining <= 0) {
            throw AiBudgetExhaustedException::create();
        }
        if ($remaining - $inputUnits < self::MINIMAL_ANSWER_UNITS) {
            throw AiBudgetExhaustedException::insufficientFor($inputUnits, $remaining);
        }

        return min($wantedAnswer, $remaining - $inputUnits);
    }

    /**
     * @throws InvalidValueException
     */
    public function record(StructureId $structureId, AccountId $accountId, string $purpose, Completion $completion): void
    {
        $this->usages->log(new AiUsage(
            AiUsageId::make($this->idGenerator->generate()),
            $structureId,
            $accountId,
            new Slug($purpose),
            new Label(mb_substr($completion->provider, 0, 120), 120),
            new UsageUnits(min(UsageUnits::MAX, max(0, $completion->units))),
            $this->clock->now(),
        ));
    }
}
