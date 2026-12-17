<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\CreateDocument;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Document\DocumentDetails;

final readonly class CreateDocumentResponse implements UseCaseResponseInterface
{
    public function __construct(
        public DocumentDetails $readModel,
    ) {}
}
