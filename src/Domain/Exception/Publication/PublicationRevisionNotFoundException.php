<?php

declare(strict_types=1);

namespace App\Domain\Exception\Publication;

use App\Domain\Exception\NotFoundException;

final class PublicationRevisionNotFoundException extends NotFoundException
{
    public static function withNumber(int $number): self
    {
        return new self(\sprintf('Revision %d of this publication not found.', $number));
    }
}
