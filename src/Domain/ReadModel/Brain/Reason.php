<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Brain;

/**
 * Why something is recommended: the rule that matched ("theme", "title", "content", "skill")
 * and what it matched on.
 */
final readonly class Reason
{
    public function __construct(
        public string $rule,
        public string $value,
    ) {}
}
