<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Document\PrepareDocumentVersion\PrepareDocumentVersionRequest;
use App\Application\UseCase\Document\PrepareDocumentVersion\PrepareDocumentVersionUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\DocumentOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\DocumentVersionContentInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<DocumentVersionContentInput, DocumentOutput>
 */
final readonly class PrepareDocumentVersionProcessor implements ProcessorInterface
{
    public function __construct(
        private PrepareDocumentVersionUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): DocumentOutput
    {
        return DocumentOutput::fromReadModel($this->useCase->execute(new PrepareDocumentVersionRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->content))->readModel);
    }
}
