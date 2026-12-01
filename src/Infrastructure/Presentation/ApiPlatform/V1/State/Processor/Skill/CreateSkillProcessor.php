<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Skill;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Skill\CreateSkill\CreateSkillRequest;
use App\Application\UseCase\Skill\CreateSkill\CreateSkillUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill\CreateSkillInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill\SkillOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<CreateSkillInput, SkillOutput>
 */
final readonly class CreateSkillProcessor implements ProcessorInterface
{
    public function __construct(
        private CreateSkillUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): SkillOutput
    {
        return SkillOutput::fromReadModel($this->useCase->execute(new CreateSkillRequest($this->currentUser->id(), $data->code, $data->labelFr, $data->labelEn))->readModel);
    }
}
