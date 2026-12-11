<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\QualifyArticle;

use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Knowledge\KnowledgePresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Knowledge\InvalidQualificationException;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Workflow\TransitionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;

/**
 * Moves an article through its qualification: draft → in review → validated → archived
 * (or back to draft when changes are requested).
 *
 * @implements UseCaseInterface<QualifyArticleRequest, QualifyArticleResponse>
 */
final readonly class QualifyArticleUseCase implements UseCaseInterface
{
    private const array TRANSITIONS = ['submit', 'request_changes', 'validate', 'archive'];

    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
        private KnowledgePresenter $presenter,
        private KnowledgeArticleRepositoryInterface $articles,
        private WorkflowEngineInterface $workflow,
        private ClockInterface $clock,
    ) {}

    /**
     * @param QualifyArticleRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws KnowledgeArticleNotFoundException
     * @throws InvalidQualificationException
     * @throws TransitionNotAllowedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): QualifyArticleResponse
    {
        if (!\in_array($request->transition, self::TRANSITIONS, true)) {
            throw new InvalidValueException('Unknown qualification step.');
        }
        $actor = $this->accessControl->actor($request->actorId);
        $article = $this->knowledgeAccess->load($actor, $request->articleId);
        if ('validate' === $request->transition) {
            $article->assertValidatableBy($actor->id());
        }
        if (!\in_array($request->transition, $this->knowledgeAccess->allowedTransitions($actor, $article, self::TRANSITIONS), true)) {
            throw ActionNotAllowedException::missingRole('coordinator');
        }

        $this->workflow->apply(KnowledgePresenter::WORKFLOW, $article, $request->transition);
        $article->touch($this->clock->now());
        $this->articles->save($article);

        return new QualifyArticleResponse($this->presenter->present($actor, $article));
    }
}
