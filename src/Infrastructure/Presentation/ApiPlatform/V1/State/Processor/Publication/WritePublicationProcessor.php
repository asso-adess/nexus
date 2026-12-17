<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Publication\WritePublication\WritePublicationRequest;
use App\Application\UseCase\Publication\WritePublication\WritePublicationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicationOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\WritePublicationInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<WritePublicationInput, PublicationOutput>
 */
final readonly class WritePublicationProcessor implements ProcessorInterface
{
    public function __construct(
        private WritePublicationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): PublicationOutput
    {
        return PublicationOutput::fromReadModel($this->useCase->execute(new WritePublicationRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->language, $data->title, $data->body, $data->slug, $data->metaTitle, $data->metaDescription, $data->categoryId, $data->tags, $data->blocks, $data->excerpt, $data->coverId))->readModel);
    }
}
