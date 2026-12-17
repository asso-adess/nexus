<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Exercise\CapitaliseLesson\CapitaliseLessonRequest;
use App\Application\UseCase\Exercise\CapitaliseLesson\CapitaliseLessonUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\CapitaliseLessonInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<CapitaliseLessonInput, KnowledgeArticleOutput>
 */
final readonly class CapitaliseLessonProcessor implements ProcessorInterface
{
    public function __construct(
        private CapitaliseLessonUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): KnowledgeArticleOutput
    {
        return KnowledgeArticleOutput::fromReadModel($this->useCase->execute(new CapitaliseLessonRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->title, $data->level))->readModel);
    }
}
