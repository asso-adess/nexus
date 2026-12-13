<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Document\RenameDocument\RenameDocumentRequest;
use App\Application\UseCase\Document\RenameDocument\RenameDocumentUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\DocumentOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\RenameDocumentInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<RenameDocumentInput, DocumentOutput>
 */
final readonly class RenameDocumentProcessor implements ProcessorInterface
{
    public function __construct(
        private RenameDocumentUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): DocumentOutput
    {
        return DocumentOutput::fromReadModel($this->useCase->execute(new RenameDocumentRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->reference, $data->title, $data->classification))->readModel);
    }
}
