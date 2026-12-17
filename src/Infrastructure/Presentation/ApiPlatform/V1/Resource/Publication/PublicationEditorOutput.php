<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\PublicationEditor;

final readonly class PublicationEditorOutput
{
    /**
     * @param list<RevisionOutput>    $revisions
     * @param list<TranslationOutput> $translations
     * @param list<string>            $missingLanguages languages it can still be translated in
     */
    public function __construct(
        public PublicationOutput $publication,
        public array $revisions,
        public array $translations = [],
        public array $missingLanguages = [],
    ) {}

    public static function fromReadModel(PublicationEditor $editor): self
    {
        return new self(PublicationOutput::fromManaged($editor->managed), array_map(RevisionOutput::fromReadModel(...), $editor->revisions), array_map(TranslationOutput::fromReadModel(...), $editor->translations), $editor->missingLanguages);
    }
}
