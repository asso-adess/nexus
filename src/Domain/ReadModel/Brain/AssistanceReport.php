<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Brain;

/**
 * Deterministic recommendations for a described need: no AI involved.
 */
final readonly class AssistanceReport
{
    /**
     * @param list<string>         $keywords significant words read in the need
     * @param list<string>         $themes   labels of the themes recognised in the need
     * @param list<Recommendation> $articles validated articles the reader may read, best first
     * @param list<Recommendation> $members  members with a verified skill, in the reader's structures
     */
    public function __construct(
        public array $keywords,
        public array $themes,
        public array $articles,
        public array $members,
    ) {}
}
