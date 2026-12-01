<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * A possibly empty list of distinct slugs (skill codes, tags...), in their given order.
 *
 * @implements \IteratorAggregate<int, Slug>
 */
final readonly class SlugList implements \IteratorAggregate, \Countable, \Stringable
{
    /** @var list<Slug> */
    private array $slugs;

    /**
     * @param list<string> $values
     *
     * @throws InvalidValueException
     */
    public function __construct(array $values)
    {
        $slugs = [];
        foreach ($values as $value) {
            $slug = new Slug($value);
            $slugs[$slug->value()] = $slug;
        }
        $this->slugs = array_values($slugs);
    }

    public static function none(): self
    {
        try {
            return new self([]);
        } catch (InvalidValueException $exception) {
            throw new \LogicException('An empty list is always valid.', 0, $exception);
        }
    }

    /**
     * @throws InvalidValueException
     */
    public static function fromString(string $value): self
    {
        return new self(array_values(array_filter(array_map(trim(...), explode(',', $value)), static fn (string $slug): bool => '' !== $slug)));
    }

    public function contains(Slug $slug): bool
    {
        return \in_array($slug->value(), $this->values(), true);
    }

    /**
     * @return list<string>
     */
    public function values(): array
    {
        return array_map(static fn (Slug $slug): string => $slug->value(), $this->slugs);
    }

    /**
     * @return \ArrayIterator<int, Slug>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->slugs);
    }

    public function count(): int
    {
        return \count($this->slugs);
    }

    public function __toString(): string
    {
        return implode(',', $this->values());
    }
}
