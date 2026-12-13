<?php

declare(strict_types=1);

namespace App\Domain\Exception\Document;

use App\Domain\Exception\InvalidDataException;

final class InvalidDocumentChangeException extends InvalidDataException
{
    public static function transition(string $from, string $to): self
    {
        return new self(\sprintf('A document version cannot go from "%s" to "%s".', $from, $to));
    }

    public static function frozen(): self
    {
        return new self('Only a preparatory version can be changed: an approved version is frozen, prepare a new one.');
    }

    public static function preparatoryVersionExists(): self
    {
        return new self('This document already has a preparatory version: change it, or approve or archive it first.');
    }

    public static function nothingToChange(): self
    {
        return new self('Give a reference, a title or a classification to change.');
    }
}
