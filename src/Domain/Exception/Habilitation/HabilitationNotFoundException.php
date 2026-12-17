<?php

declare(strict_types=1);

namespace App\Domain\Exception\Habilitation;

use App\Domain\Exception\NotFoundException;

final class HabilitationNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Authorisation "%s" not found.', $id));
    }
}
