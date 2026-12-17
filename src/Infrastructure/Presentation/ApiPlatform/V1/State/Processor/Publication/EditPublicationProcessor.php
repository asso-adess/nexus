<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Publication\EditPublication\EditPublicationRequest;
use App\Application\UseCase\Publication\EditPublication\EditPublicationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\EditPublicationInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<EditPublicationInput, PublicationOutput>
 */
final readonly class EditPublicationProcessor implements ProcessorInterface
{
    public function __construct(
        private EditPublicationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): PublicationOutput
    {
        return PublicationOutput::fromManaged($this->useCase->execute(new EditPublicationRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->title, $data->body, $data->slug, $data->metaTitle, $data->metaDescription, $data->categoryId, $data->tags, $data->blocks, $data->excerpt, $data->coverId))->readModel);
    }
}
