<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Participation;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mission\MissionId;
use App\Domain\ValueObject\Mission\ParticipationId;
use App\Domain\ValueObject\Mission\ParticipationStatus;
use PHPUnit\Framework\TestCase;

final class ParticipationTest extends TestCase
{
    public function testAnApplicantIsThenAssigned(): void
    {
        $participation = Participation::apply(ParticipationId::make('1'), MissionId::make('m'), AccountId::make('lea'), new \DateTimeImmutable());
        self::assertSame(ParticipationStatus::Applied, $participation->status());

        $participation->assign(AccountId::make('coordinator'), new \DateTimeImmutable('2026-12-01'));
        $participation->assign(AccountId::make('other'), new \DateTimeImmutable('2026-12-02'));
        self::assertTrue($participation->isAssigned());
        self::assertSame('coordinator', $participation->assignedBy()?->value());
    }

    public function testACoordinatorAssignsDirectly(): void
    {
        $participation = Participation::assignDirectly(ParticipationId::make('1'), MissionId::make('m'), AccountId::make('lea'), AccountId::make('coordinator'), new \DateTimeImmutable());

        self::assertTrue($participation->isAssigned());
    }
}
