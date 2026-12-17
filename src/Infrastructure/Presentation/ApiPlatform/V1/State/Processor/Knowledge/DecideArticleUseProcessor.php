<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Knowledge\DecideArticleUse\DecideArticleUseRequest;
use App\Application\UseCase\Knowledge\DecideArticleUse\DecideArticleUseUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\DecideArticleUseInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<DecideArticleUseInput, KnowledgeArticleOutput>
 */
final readonly class DecideArticleUseProcessor implements ProcessorInterface
{
    public function __construct(
        private DecideArticleUseUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): KnowledgeArticleOutput
    {
        return KnowledgeArticleOutput::fromReadModel($this->useCase->execute(new DecideArticleUseRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->decision))->readModel);
    }
}
