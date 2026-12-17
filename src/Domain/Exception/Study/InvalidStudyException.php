<?php

declare(strict_types=1);

namespace App\Domain\Exception\Study;

use App\Domain\Exception\InvalidDataException;

final class InvalidStudyException extends InvalidDataException
{
    public static function notADraft(): self
    {
        return new self('Only a draft study can be changed.');
    }

    public static function noAnalysis(): self
    {
        return new self('A study needs an analysis before it is submitted for review.');
    }

    public static function ownStudy(): self
    {
        return new self('The lead of a study cannot review it.');
    }

    public static function notAMember(): self
    {
        return new self('A contributor must be a member of the structure of the study.');
    }

    public static function unknownTransition(): self
    {
        return new self('Unknown study transition.');
    }
}
