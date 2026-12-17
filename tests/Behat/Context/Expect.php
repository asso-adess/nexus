<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

/**
 * Minimal assertions for Behat steps. PHPUnit's Assert cannot format its failure
 * messages outside a PHPUnit run, which hides the real reason of a failing step.
 */
final class Expect
{
    public static function same(mixed $expected, mixed $actual, string $context = ''): void
    {
        if ($expected !== $actual) {
            throw new \RuntimeException(\sprintf("Expected %s, got %s.\n%s", var_export($expected, true), var_export($actual, true), mb_substr($context, 0, 2000)));
        }
    }

    public static function true(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new \RuntimeException($message);
        }
    }
}
