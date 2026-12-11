<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Skill;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Skill\ListSkills\ListSkillsRequest;
use App\Application\UseCase\Skill\ListSkills\ListSkillsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill\SkillOutput;

/**
 * @implements ProviderInterface<SkillOutput>
 */
final readonly class ListSkillsProvider implements ProviderInterface
{
    public function __construct(
        private ListSkillsUseCase $useCase,
    ) {}

    /**
     * @return list<SkillOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(SkillOutput::fromReadModel(...), $this->useCase->execute(new ListSkillsRequest())->readModel);
    }
}
