<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\PublicationEditor;

final readonly class PublicationEditorOutput
{
    /**
     * @param list<RevisionOutput> $revisions
     */
    public function __construct(
        public PublicationOutput $publication,
        public array $revisions,
    ) {}

    public static function fromReadModel(PublicationEditor $editor): self
    {
        return new self(PublicationOutput::fromManaged($editor->managed), array_map(RevisionOutput::fromReadModel(...), $editor->revisions));
    }
}
