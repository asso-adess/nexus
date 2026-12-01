<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Knowledge\RewriteArticle\RewriteArticleRequest;
use App\Application\UseCase\Knowledge\RewriteArticle\RewriteArticleUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\RewriteArticleInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<RewriteArticleInput, KnowledgeArticleOutput>
 */
final readonly class RewriteArticleProcessor implements ProcessorInterface
{
    public function __construct(
        private RewriteArticleUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): KnowledgeArticleOutput
    {
        return KnowledgeArticleOutput::fromReadModel($this->useCase->execute(new RewriteArticleRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->title, $data->content, $data->level))->readModel);
    }
}
