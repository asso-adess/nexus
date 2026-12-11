<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\DecideArticleUse;

use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Knowledge\KnowledgePresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\ArticleDecision;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Knowledge\InvalidArticleDecisionException;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\ArticleDecisionRepositoryInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Knowledge\ArticleDecisionId;
use App\Domain\ValueObject\Knowledge\ArticleDecisionKind;

/**
 * An administrator of the article's structure decides its use, beyond the validation of its
 * content: authorising or withdrawing its diffusion outside the structure (to the network or the
 * public, as its level says), allowing or forbidding its processing by an AI provider. Each
 * decision is kept, with its scope, its author and its date.
 *
 * @implements UseCaseInterface<DecideArticleUseRequest, DecideArticleUseResponse>
 */
final readonly class DecideArticleUseUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
        private KnowledgePresenter $presenter,
        private KnowledgeArticleRepositoryInterface $articles,
        private ArticleDecisionRepositoryInterface $decisions,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
        private TransactionInterface $transaction,
    ) {}

    /**
     * @param DecideArticleUseRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws KnowledgeArticleNotFoundException
     * @throws InvalidArticleDecisionException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): DecideArticleUseResponse
    {
        $kind = ArticleDecisionKind::fromRequest($request->decision);
        $actor = $this->accessControl->actor($request->actorId);
        $article = $this->knowledgeAccess->load($actor, $request->articleId);
        if (!$this->knowledgeAccess->canDecideUse($actor, $article)) {
            throw ActionNotAllowedException::missingRole(HabilitationRole::Admin->value);
        }

        $now = $this->clock->now();
        $article->decide($kind, $now);
        $decision = new ArticleDecision(ArticleDecisionId::make($this->idGenerator->generate()), $article->id(), $article->structureId(), $kind, $article->level(), $actor->id(), $now);
        $this->transaction->run(function () use ($article, $decision): void {
            $this->articles->save($article);
            $this->decisions->add($decision);
        });

        return new DecideArticleUseResponse($this->presenter->present($actor, $article));
    }
}
