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
    /**
     * Members of the network: holders of a valid membership (a habilitation) in any structure. An
     * active account without membership does not read it. Like "public", this diffusion outside the
     * structure needs an express authorisation, distinct from the validation of the content.
     */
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

    /**
     * Whether the level reaches people outside the article's structure: such a diffusion needs an
     * express authorisation.
     */
    public function goesBeyondItsStructure(): bool
    {
        return self::Public === $this || self::Members === $this;
    }

    public function requiresNetworkMembership(): bool
    {
        return self::Members === $this;
    }

    public function requiresAccount(): bool
    {
        return self::Public !== $this;
    }
}
