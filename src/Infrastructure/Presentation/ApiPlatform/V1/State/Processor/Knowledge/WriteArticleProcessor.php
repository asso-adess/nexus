<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Knowledge\WriteArticle\WriteArticleRequest;
use App\Application\UseCase\Knowledge\WriteArticle\WriteArticleUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\WriteArticleInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<WriteArticleInput, KnowledgeArticleOutput>
 */
final readonly class WriteArticleProcessor implements ProcessorInterface
{
    public function __construct(
        private WriteArticleUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): KnowledgeArticleOutput
    {
        return KnowledgeArticleOutput::fromReadModel($this->useCase->execute(new WriteArticleRequest($this->currentUser->id(), $data->structureId, $data->title, $data->content, $data->level))->readModel);
    }
}
