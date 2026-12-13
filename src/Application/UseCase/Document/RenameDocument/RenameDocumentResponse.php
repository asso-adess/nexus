<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\RenameDocument;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Document\DocumentDetails;

final readonly class RenameDocumentResponse implements UseCaseResponseInterface
{
    public function __construct(
        public DocumentDetails $readModel,
    ) {}
}
