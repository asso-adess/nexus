<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study;

use App\Domain\ReadModel\Study\StudyDetails;

final readonly class StudyOutput
{
    /**
     * @param list<string> $contributors
     * @param list<string> $transitions
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $title,
        public string $problem,
        public ?string $analysis,
        public string $status,
        public string $lead,
        public array $contributors,
        public ?string $articleId,
        public array $transitions,
    ) {}

    public static function fromReadModel(StudyDetails $study): self
    {
        return new self($study->id, $study->structureId, $study->title, $study->problem, $study->analysis, $study->status, $study->leadName, $study->contributors, $study->articleId, $study->transitions);
    }
}
