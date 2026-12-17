<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\ListStructureDocuments;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Document\DocumentDetails;

final readonly class ListStructureDocumentsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<DocumentDetails> $readModel
     * @param bool                  $manages   whether the actor registers and prepares documents there
     */
    public function __construct(
        public array $readModel,
        public bool $manages,
    ) {}
}
