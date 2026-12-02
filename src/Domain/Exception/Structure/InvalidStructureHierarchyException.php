<?php

declare(strict_types=1);

namespace App\Domain\Exception\Structure;

use App\Domain\Exception\InvalidDataException;

final class InvalidStructureHierarchyException extends InvalidDataException
{
    public static function internationalHasNoParent(): self
    {
        return new self('The international structure cannot have a parent nor a country.');
    }

    public static function nationalNeedsInternationalParent(): self
    {
        return new self('A national association must be attached to the international structure.');
    }

    public static function nationalNeedsCountry(): self
    {
        return new self('A national association must have a country.');
    }
}
