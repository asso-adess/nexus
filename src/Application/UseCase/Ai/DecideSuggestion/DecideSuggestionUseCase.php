<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\DecideSuggestion;

use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Ai\AiSuggestionNotFoundException;
use App\Domain\Exception\Ai\SuggestionAlreadyDecidedException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Knowledge\InvalidQualificationException;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\AiSuggestionRepositoryInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\ReadModel\Ai\SuggestionDetails;
use App\Domain\ValueObject\Ai\AiSuggestionId;
use App\Domain\ValueObject\Shared\Text;

/**
 * A human accepts or rejects a suggestion. An accepted summary is written at the top of the
 * article, which must be a draft: it is then qualified again like any change.
 *
 * @implements UseCaseInterface<DecideSuggestionRequest, DecideSuggestionResponse>
 */
final readonly class DecideSuggestionUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
        private AiSuggestionRepositoryInterface $suggestions,
        private KnowledgeArticleRepositoryInterface $articles,
        private TransactionInterface $transaction,
        private ClockInterface $clock,
    ) {}

    /**
     * @param DecideSuggestionRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws AiSuggestionNotFoundException
     * @throws KnowledgeArticleNotFoundException
     * @throws SuggestionAlreadyDecidedException
     * @throws InvalidQualificationException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): DecideSuggestionResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $suggestion = $this->suggestions->get(AiSuggestionId::make($request->suggestionId));
        } catch (InvalidValueException) {
            throw AiSuggestionNotFoundException::withId($request->suggestionId);
        }
        $article = $this->knowledgeAccess->load($actor, $suggestion->articleId()->value());
        if (!$this->knowledgeAccess->canEdit($actor, $article)) {
            throw ActionNotAllowedException::missingRole('coordinator');
        }
        $now = $this->clock->now();
        $suggestion->decide($request->accept, $actor->id(), $now);
        if ($request->accept) {
            $article->rewrite($article->title(), new Text($suggestion->text()->value()."\n\n".$article->content()->value()), $article->level(), $now);
        }
        $this->transaction->run(function () use ($suggestion, $article, $request): void {
            $this->suggestions->save($suggestion);
            if ($request->accept) {
                $this->articles->save($article);
            }
        });

        return new DecideSuggestionResponse(SuggestionDetails::of($suggestion));
    }
}
