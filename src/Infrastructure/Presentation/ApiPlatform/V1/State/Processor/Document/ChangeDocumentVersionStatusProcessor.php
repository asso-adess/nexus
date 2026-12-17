<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Document\ChangeDocumentVersionStatus\ChangeDocumentVersionStatusRequest;
use App\Application\UseCase\Document\ChangeDocumentVersionStatus\ChangeDocumentVersionStatusUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\DocumentOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\ChangeDocumentVersionStatusInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<ChangeDocumentVersionStatusInput, DocumentOutput>
 */
final readonly class ChangeDocumentVersionStatusProcessor implements ProcessorInterface
{
    public function __construct(
        private ChangeDocumentVersionStatusUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): DocumentOutput
    {
        return DocumentOutput::fromReadModel($this->useCase->execute(new ChangeDocumentVersionStatusRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->transition))->readModel);
    }
}
