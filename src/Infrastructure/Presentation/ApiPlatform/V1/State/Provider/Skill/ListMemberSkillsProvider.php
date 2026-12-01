<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Skill;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Skill\ListMemberSkills\ListMemberSkillsRequest;
use App\Application\UseCase\Skill\ListMemberSkills\ListMemberSkillsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill\MemberSkillOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<MemberSkillOutput>
 */
final readonly class ListMemberSkillsProvider implements ProviderInterface
{
    public function __construct(
        private ListMemberSkillsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{accountId?: string} $uriVariables
     *
     * @return list<MemberSkillOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(MemberSkillOutput::fromReadModel(...), $this->useCase->execute(new ListMemberSkillsRequest($this->currentUser->id(), $uriVariables['accountId'] ?? ''))->readModel);
    }
}
