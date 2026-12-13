<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Document\CreateDocument\CreateDocumentRequest;
use App\Application\UseCase\Document\CreateDocument\CreateDocumentUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\DocumentOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\CreateDocumentInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<CreateDocumentInput, DocumentOutput>
 */
final readonly class CreateDocumentProcessor implements ProcessorInterface
{
    public function __construct(
        private CreateDocumentUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): DocumentOutput
    {
        return DocumentOutput::fromReadModel($this->useCase->execute(new CreateDocumentRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->reference, $data->title, $data->classification, $data->content))->readModel);
    }
}
