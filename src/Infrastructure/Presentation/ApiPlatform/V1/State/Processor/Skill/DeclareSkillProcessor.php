<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Skill;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Skill\DeclareSkill\DeclareSkillRequest;
use App\Application\UseCase\Skill\DeclareSkill\DeclareSkillUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill\DeclareSkillInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill\MemberSkillOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<DeclareSkillInput, MemberSkillOutput>
 */
final readonly class DeclareSkillProcessor implements ProcessorInterface
{
    public function __construct(
        private DeclareSkillUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): MemberSkillOutput
    {
        return MemberSkillOutput::fromReadModel($this->useCase->execute(new DeclareSkillRequest($this->currentUser->id(), $data->skillCode, $data->level))->readModel);
    }
}
