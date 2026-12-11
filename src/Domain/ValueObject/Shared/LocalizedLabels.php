<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * A label translated in one or more languages ({"fr": "Prévention", "nl": "Preventie"}), at least one.
 */
final readonly class LocalizedLabels implements \Stringable
{
    public const int MAX_LENGTH = 80;

    /** @var array<string, Label> */
    private array $labels;

    /**
     * @param array<string, string> $labels label by ISO 639-1 language code; empty labels are ignored
     *
     * @throws InvalidValueException
     */
    public function __construct(array $labels)
    {
        $valid = [];
        foreach ($labels as $language => $label) {
            if ('' === trim($label)) {
                continue;
            }
            $valid[new LanguageCode((string) $language)->value()] = new Label($label, self::MAX_LENGTH);
        }
        if ([] === $valid) {
            throw new InvalidValueException('A label must be given in at least one language.');
        }
        ksort($valid);
        $this->labels = $valid;
    }

    /**
     * @throws InvalidValueException
     */
    public static function fromString(string $json): self
    {
        $labels = json_decode($json, true);
        if (!\is_array($labels)) {
            throw new InvalidValueException('Malformed translated label.');
        }

        $strings = [];
        foreach ($labels as $language => $label) {
            $strings[(string) $language] = \is_string($label) ? $label : '';
        }

        return new self($strings);
    }

    /**
     * The label in this language, or in the first language it has.
     */
    public function in(LanguageCode $language): string
    {
        return ($this->labels[$language->value()] ?? $this->labels[array_key_first($this->labels)])->value();
    }

    /**
     * @return list<string>
     */
    public function languages(): array
    {
        return array_map(strval(...), array_keys($this->labels));
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return array_map(static fn (Label $label): string => $label->value(), $this->labels);
    }

    public function __toString(): string
    {
        return json_encode($this->toArray(), \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR);
    }
}
