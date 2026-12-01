<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

/**
 * Values shared between the contexts of one scenario (identifiers, tokens...).
 */
final class SharedStorage
{
    /** @var array<string, string> */
    private array $values = [];

    public function set(string $name, string $value): void
    {
        $this->values[$name] = $value;
    }

    public function get(string $name): string
    {
        return $this->values[$name] ?? throw new \LogicException(\sprintf('Nothing remembered under "%s".', $name));
    }

    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        return $this->values;
    }
}
