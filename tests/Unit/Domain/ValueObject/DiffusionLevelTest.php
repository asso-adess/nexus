<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use PHPUnit\Framework\TestCase;

final class DiffusionLevelTest extends TestCase
{
    public function testEachLevelSaysWhoMayRead(): void
    {
        self::assertFalse(DiffusionLevel::Public->requiresAccount());
        self::assertNull(DiffusionLevel::Members->requiredRole());
        self::assertTrue(DiffusionLevel::Members->requiresAccount());
        self::assertSame(HabilitationRole::Member, DiffusionLevel::Structure->requiredRole());
        self::assertSame(HabilitationRole::Coordinator, DiffusionLevel::Restricted->requiredRole());
    }
}
