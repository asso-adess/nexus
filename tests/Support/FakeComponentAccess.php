<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Domain\Port\Activation\ComponentAccessInterface;
use App\Domain\ValueObject\Activation\Component;

/**
 * Test double: the tests run as an isolated demonstration (fictitious data), so components are
 * open unless a test closes one, as the real default does.
 */
final class FakeComponentAccess implements ComponentAccessInterface
{
    /** @var array<string, true> */
    private static array $closed = [];

    public static function close(Component $component): void
    {
        self::$closed[$component->value] = true;
    }

    public static function openAll(): void
    {
        self::$closed = [];
    }

    public function isOpen(Component $component): bool
    {
        return !isset(self::$closed[$component->value]);
    }
}
