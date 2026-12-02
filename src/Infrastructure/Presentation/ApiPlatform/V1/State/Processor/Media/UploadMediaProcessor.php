<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Media;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Media\UploadMedia\UploadMediaRequest;
use App\Application\UseCase\Media\UploadMedia\UploadMediaUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Media\MediaOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Media\UploadMediaInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<UploadMediaInput, MediaOutput>
 */
final readonly class UploadMediaProcessor implements ProcessorInterface
{
    public function __construct(
        private UploadMediaUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): MediaOutput
    {
        // Malformed base64 gives empty contents, refused by the use case as "not an image".
        $contents = (string) base64_decode($data->contentBase64, true);

        return MediaOutput::fromReadModel($this->useCase->execute(new UploadMediaRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->fileName, $contents, $data->alt))->readModel);
    }
}
