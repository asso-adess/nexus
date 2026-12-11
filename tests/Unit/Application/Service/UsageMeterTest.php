<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Service;

use App\Application\Service\Ai\UsageMeter;
use App\Domain\Entity\AiBudget;
use App\Domain\Exception\Ai\AiBudgetExhaustedException;
use App\Domain\Exception\Ai\AiNotActivatedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\AiUsageRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Ai\Prompt;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

/**
 * AI-03 and audit finding A10: activation and budget are checked before anything is sent, and
 * the text sent counts against the budget.
 */
final class UsageMeterTest extends TestCase
{
    public function testWithoutBudgetOrActivationNothingIsSent(): void
    {
        $this->expectException(AiNotActivatedException::class);
        $this->meter(null, 0)->allowance(StructureId::make('fr'), 10, 400);
    }

    public function testABudgetAloneDoesNotActivateAi(): void
    {
        $this->expectException(AiNotActivatedException::class);
        $this->meter($this->budget(1000, false), 0)->allowance(StructureId::make('fr'), 10, 400);
    }

    public function testTheAnswerIsCappedToWhatTheTextSentLeaves(): void
    {
        self::assertSame(400, $this->meter($this->budget(1000, true), 0)->allowance(StructureId::make('fr'), 100, 400));
        self::assertSame(150, $this->meter($this->budget(1000, true), 750)->allowance(StructureId::make('fr'), 100, 400), '250 left, 100 for the text sent.');
    }

    public function testARequestWhoseTextExceedsTheBalanceIsRefusedBeforeSending(): void
    {
        $this->expectException(AiBudgetExhaustedException::class);
        $this->expectExceptionMessage('nothing was sent');
        $this->meter($this->budget(1000, true), 900)->allowance(StructureId::make('fr'), 90, 400);
    }

    public function testASpentBudgetIsRefused(): void
    {
        $this->expectException(AiBudgetExhaustedException::class);
        $this->meter($this->budget(1000, true), 1000)->allowance(StructureId::make('fr'), 1, 400);
    }

    public function testTheCostOfTheTextSentIsEstimatedBeforeSending(): void
    {
        self::assertSame(3, Prompt::estimateInputUnits('Résumer', 'Crue'), '11 characters, one unit per four, rounded up.');
    }

    public function testADeactivationStopsAiWhateverTheBudget(): void
    {
        $budget = $this->budget(1000, true);
        $budget->switch(false, AccountId::make('admin'), new \DateTimeImmutable());

        self::assertFalse($budget->isEnabled());
        $this->expectException(AiNotActivatedException::class);
        $this->meter($budget, 0)->allowance(StructureId::make('fr'), 1, 400);
    }

    private function budget(int $units, bool $enabled): AiBudget
    {
        $budget = new AiBudget(StructureId::make('fr'), new UsageUnits($units), AccountId::make('admin'), new \DateTimeImmutable());
        $budget->switch($enabled, AccountId::make('admin'), new \DateTimeImmutable());

        return $budget;
    }

    private function meter(?AiBudget $budget, int $used): UsageMeter
    {
        $usages = $this->createStub(AiUsageRepositoryInterface::class);
        $usages->method('findBudget')->willReturn($budget);
        $usages->method('unitsUsed')->willReturn($used);
        $clock = $this->createStub(ClockInterface::class);
        $clock->method('now')->willReturn(new \DateTimeImmutable('2026-12-11'));

        return new UsageMeter($usages, $this->createStub(IdGeneratorInterface::class), $clock);
    }
}
