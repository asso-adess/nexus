<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Contribution;
use App\Domain\Exception\Contribution\InvalidContributionException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Contribution\ContributionId;
use App\Domain\ValueObject\Contribution\ContributionStatus;
use App\Domain\ValueObject\Contribution\Duration;
use App\Domain\ValueObject\Mission\MissionId;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class ContributionTest extends TestCase
{
    public function testACoordinatorReviewsAContributionOnce(): void
    {
        $contribution = $this->contribution();
        $contribution->validate(AccountId::make('coordinator'), new \DateTimeImmutable());
        self::assertSame(ContributionStatus::Validated, $contribution->status());

        $this->expectException(InvalidContributionException::class);
        $contribution->reject(AccountId::make('coordinator'), new \DateTimeImmutable());
    }

    public function testNobodyReviewsTheirOwnContribution(): void
    {
        $this->expectException(InvalidContributionException::class);
        $this->contribution()->validate(AccountId::make('lea'), new \DateTimeImmutable());
    }

    public function testADurationIsBetweenOneMinuteAndOneDay(): void
    {
        self::assertSame(90, new Duration(90)->minutes());
        $this->expectException(InvalidValueException::class);
        new Duration(1441);
    }

    private function contribution(): Contribution
    {
        return new Contribution(ContributionId::make('1'), MissionId::make('m'), StructureId::make('s'), AccountId::make('lea'), new Duration(120), new Text('Accueil du public'), new \DateTimeImmutable());
    }
}
