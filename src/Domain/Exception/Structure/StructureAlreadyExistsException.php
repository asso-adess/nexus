<?php

declare(strict_types=1);

namespace App\Domain\Exception\Structure;

use App\Domain\Exception\AlreadyExistException;

final class StructureAlreadyExistsException extends AlreadyExistException
{
    public static function withCode(string $code): self
    {
        return new self(\sprintf('A structure with the code "%s" already exists.', $code));
    }

    public static function international(): self
    {
        return new self('ADESS International already exists: there is only one international structure.');
    }
}
