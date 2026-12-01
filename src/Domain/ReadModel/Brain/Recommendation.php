<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Brain;

final readonly class Recommendation
{
    /**
     * @param list<Reason> $reasons
     */
    public function __construct(
        public string $id,
        public string $label,
        public int $score,
        public array $reasons,
    ) {}
}
