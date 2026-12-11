<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Skill;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Skill\VerifySkill\VerifySkillRequest;
use App\Application\UseCase\Skill\VerifySkill\VerifySkillUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill\MemberSkillOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<mixed, MemberSkillOutput>
 */
final readonly class VerifySkillProcessor implements ProcessorInterface
{
    public function __construct(
        private VerifySkillUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): MemberSkillOutput
    {
        return MemberSkillOutput::fromReadModel($this->useCase->execute(new VerifySkillRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
