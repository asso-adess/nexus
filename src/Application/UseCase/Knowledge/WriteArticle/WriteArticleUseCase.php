<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\WriteArticle;

use App\Application\Service\Knowledge\KnowledgePresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A member of a structure writes a knowledge article on its behalf, with a diffusion level.
 *
 * @implements UseCaseInterface<WriteArticleRequest, WriteArticleResponse>
 */
final readonly class WriteArticleUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private KnowledgeArticleRepositoryInterface $articles,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
        private KnowledgePresenter $presenter,
    ) {}

    /**
     * @param WriteArticleRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): WriteArticleResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Member);

        $article = new KnowledgeArticle(
            KnowledgeArticleId::make($this->idGenerator->generate()),
            $structure->id(),
            $actor->id(),
            new Label($request->title),
            new Text($request->content),
            DiffusionLevel::tryFrom($request->level) ?? throw new InvalidValueException('Unknown diffusion level.'),
            $this->clock->now(),
        );
        $this->articles->save($article);

        return new WriteArticleResponse($this->presenter->present($actor, $article));
    }
}
