<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Knowledge;

use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * Who may read a knowledge article.
 */
enum DiffusionLevel: string
{
    /** Anyone, even without an account. */
    case Public = 'public';
    /** Any active account of the ecosystem. */
    case Members = 'members';
    /** Members of the article's structure. */
    case Structure = 'structure';
    /** Coordinators and administrators of the article's structure (and its author). */
    case Restricted = 'restricted';

    /**
     * The role required in the article's structure, null when none is.
     */
    public function requiredRole(): ?HabilitationRole
    {
        return match ($this) {
            self::Public, self::Members => null,
            self::Structure => HabilitationRole::Member,
            self::Restricted => HabilitationRole::Coordinator,
        };
    }

    public function requiresAccount(): bool
    {
        return self::Public !== $this;
    }
}
