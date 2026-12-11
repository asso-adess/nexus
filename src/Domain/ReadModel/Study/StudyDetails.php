<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Study;

final readonly class StudyDetails
{
    /**
     * @param list<string> $contributors display names
     * @param list<string> $transitions  what the reader may do now (submit, request_changes, validate, publish)
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $title,
        public string $problem,
        public ?string $analysis,
        public string $status,
        public string $leadName,
        public array $contributors,
        public ?string $articleId,
        public bool $canWrite,
        public bool $canManage,
        public array $transitions,
    ) {}
}
