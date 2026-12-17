<?php

declare(strict_types=1);

namespace App\Domain\Exception\Document;

use App\Domain\Exception\NotFoundException;

final class DocumentVersionNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Document version "%s" not found.', $id));
    }
}
