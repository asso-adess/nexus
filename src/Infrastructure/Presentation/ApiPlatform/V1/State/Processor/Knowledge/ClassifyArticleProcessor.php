<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Knowledge\ClassifyArticle\ClassifyArticleRequest;
use App\Application\UseCase\Knowledge\ClassifyArticle\ClassifyArticleUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\ClassifyArticleInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<ClassifyArticleInput, KnowledgeArticleOutput>
 */
final readonly class ClassifyArticleProcessor implements ProcessorInterface
{
    public function __construct(
        private ClassifyArticleUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): KnowledgeArticleOutput
    {
        return KnowledgeArticleOutput::fromReadModel($this->useCase->execute(new ClassifyArticleRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->themes))->readModel);
    }
}
