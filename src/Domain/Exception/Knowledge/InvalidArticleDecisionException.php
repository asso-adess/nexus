<?php

declare(strict_types=1);

namespace App\Domain\Exception\Knowledge;

use App\Domain\Exception\InvalidDataException;

final class InvalidArticleDecisionException extends InvalidDataException
{
    public static function notValidated(): self
    {
        return new self('Only a validated article can be diffused outside its structure.');
    }

    public static function insideItsStructure(): self
    {
        return new self('This article is not meant for diffusion outside its structure: there is nothing to authorise.');
    }

    public static function alreadyDecided(): self
    {
        return new self('This decision is already in force.');
    }

    public static function aiOnlyForPublicArticles(): self
    {
        return new self('Only a public article may be processed by an AI provider.');
    }
}
