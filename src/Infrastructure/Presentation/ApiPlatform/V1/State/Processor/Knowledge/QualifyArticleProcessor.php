<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Knowledge\QualifyArticle\QualifyArticleRequest;
use App\Application\UseCase\Knowledge\QualifyArticle\QualifyArticleUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\QualifyArticleInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<QualifyArticleInput, KnowledgeArticleOutput>
 */
final readonly class QualifyArticleProcessor implements ProcessorInterface
{
    public function __construct(
        private QualifyArticleUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): KnowledgeArticleOutput
    {
        return KnowledgeArticleOutput::fromReadModel($this->useCase->execute(new QualifyArticleRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->transition))->readModel);
    }
}
