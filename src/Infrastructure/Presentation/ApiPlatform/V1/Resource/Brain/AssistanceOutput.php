<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Brain;

use App\Domain\ReadModel\Brain\AssistanceReport;
use App\Domain\ReadModel\Brain\Reason;
use App\Domain\ReadModel\Brain\Recommendation;

final readonly class AssistanceOutput
{
    /**
     * @param list<string>                                                                                        $keywords
     * @param list<string>                                                                                        $themes
     * @param list<array{id: string, label: string, score: int, reasons: list<array{rule: string, value: string}>}> $articles
     * @param list<array{id: string, label: string, score: int, reasons: list<array{rule: string, value: string}>}> $members
     */
    public function __construct(
        public array $keywords,
        public array $themes,
        public array $articles,
        public array $members,
    ) {}

    public static function fromReadModel(AssistanceReport $report): self
    {
        $map = static fn (Recommendation $recommendation): array => [
            'id' => $recommendation->id,
            'label' => $recommendation->label,
            'score' => $recommendation->score,
            'reasons' => array_map(static fn (Reason $reason): array => ['rule' => $reason->rule, 'value' => $reason->value], $recommendation->reasons),
        ];

        return new self($report->keywords, $report->themes, array_map($map, $report->articles), array_map($map, $report->members));
    }
}
