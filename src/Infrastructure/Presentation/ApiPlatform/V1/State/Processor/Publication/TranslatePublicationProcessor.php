<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Publication\TranslatePublication\TranslatePublicationRequest;
use App\Application\UseCase\Publication\TranslatePublication\TranslatePublicationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicationOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\TranslatePublicationInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<TranslatePublicationInput, PublicationOutput>
 */
final readonly class TranslatePublicationProcessor implements ProcessorInterface
{
    public function __construct(
        private TranslatePublicationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): PublicationOutput
    {
        return PublicationOutput::fromReadModel($this->useCase->execute(new TranslatePublicationRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->language, $data->title, $data->slug))->readModel);
    }
}
