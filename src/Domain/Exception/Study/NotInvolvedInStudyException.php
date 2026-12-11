<?php

declare(strict_types=1);

namespace App\Domain\Exception\Study;

use App\Domain\Exception\ForbiddenException;

final class NotInvolvedInStudyException extends ForbiddenException
{
    public static function create(): self
    {
        return new self('Only the lead and the contributors of the study can do this.');
    }

    public static function leadOnly(): self
    {
        return new self('Only the lead of the study or an administrator of its structure can do this.');
    }
}
