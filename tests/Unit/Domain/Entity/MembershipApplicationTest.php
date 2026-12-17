<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\MembershipApplication;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Membership\ApplicationAlreadyDecidedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Membership\ApplicationStatus;
use App\Domain\ValueObject\Membership\MembershipApplicationId;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class MembershipApplicationTest extends TestCase
{
    public function testAnApplicationIsDecidedOnce(): void
    {
        $application = $this->application();
        self::assertSame(ApplicationStatus::Pending, $application->status());

        $application->accept(AccountId::make('admin'), new \DateTimeImmutable());
        self::assertSame(ApplicationStatus::Accepted, $application->status());
        self::assertNotNull($application->decidedAt());

        $this->expectException(ApplicationAlreadyDecidedException::class);
        $application->reject(AccountId::make('admin'), new \DateTimeImmutable());
    }

    public function testAMotivationIsRequired(): void
    {
        $this->expectException(InvalidValueException::class);
        new Text('   ');
    }

    private function application(): MembershipApplication
    {
        return new MembershipApplication(MembershipApplicationId::make('1'), AccountId::make('lea'), StructureId::make('fr'), new Text('Je veux aider.'), new \DateTimeImmutable());
    }
}
