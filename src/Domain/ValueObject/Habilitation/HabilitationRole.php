<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Habilitation;

/**
 * What a person may do inside one structure. Each role includes the rights of
 * the roles below it: member < coordinator < admin.
 */
enum HabilitationRole: string
{
    case Member = 'member';
    case Coordinator = 'coordinator';
    case Admin = 'admin';

    public function includes(self $required): bool
    {
        return $this->rank() >= $required->rank();
    }

    private function rank(): int
    {
        return match ($this) {
            self::Member => 1,
            self::Coordinator => 2,
            self::Admin => 3,
        };
    }
}
