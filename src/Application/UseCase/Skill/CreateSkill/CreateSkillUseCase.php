<?php

declare(strict_types=1);

namespace App\Application\UseCase\Skill\CreateSkill;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Skill;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Skill\SkillAlreadyExistsException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\ReadModel\Skill\SkillDetails;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Skill\SkillId;

/**
 * The skills referential is a master referential of the whole network: platform administrators maintain it.
 *
 * @implements UseCaseInterface<CreateSkillRequest, CreateSkillResponse>
 */
final readonly class CreateSkillUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private SkillRepositoryInterface $skills,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param CreateSkillRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidValueException
     * @throws SkillAlreadyExistsException
     */
    public function execute(UseCaseRequestInterface $request): CreateSkillResponse
    {
        $this->accessControl->platformAdmin($request->actorId);
        $skill = new Skill(SkillId::make($this->idGenerator->generate()), new Slug($request->code), new Label($request->labelFr, 120), new Label($request->labelEn, 120), $this->clock->now());
        $this->skills->saveSkill($skill);

        return new CreateSkillResponse(SkillDetails::fromSkill($skill));
    }
}
