<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Media;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Media\ListMedia\ListMediaRequest;
use App\Application\UseCase\Media\ListMedia\ListMediaUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Media\MediaOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<MediaOutput>
 */
final readonly class ListMediaProvider implements ProviderInterface
{
    public function __construct(
        private ListMediaUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<MediaOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(MediaOutput::fromReadModel(...), $this->useCase->execute(new ListMediaRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel->media);
    }
}
