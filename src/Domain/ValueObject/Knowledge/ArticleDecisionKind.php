<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Knowledge;

use App\Domain\Exception\InvalidValueException;

/**
 * What a human decided about the use of a validated article, beyond the validation of its content:
 * its diffusion outside its structure, and its processing by an AI provider.
 */
enum ArticleDecisionKind: string
{
    case DiffusionAuthorised = 'diffusion_authorised';
    case DiffusionWithdrawn = 'diffusion_withdrawn';
    case AiProcessingAllowed = 'ai_processing_allowed';
    case AiProcessingForbidden = 'ai_processing_forbidden';

    /**
     * @throws InvalidValueException
     */
    public static function fromRequest(string $decision): self
    {
        return match ($decision) {
            'authorise_diffusion' => self::DiffusionAuthorised,
            'withdraw_diffusion' => self::DiffusionWithdrawn,
            'allow_ai' => self::AiProcessingAllowed,
            'forbid_ai' => self::AiProcessingForbidden,
            default => throw new InvalidValueException('Unknown decision: expected authorise_diffusion, withdraw_diffusion, allow_ai or forbid_ai.'),
        };
    }
}
