<?php

declare(strict_types=1);

namespace App\Application\Service\Knowledge;

use App\Domain\Entity\Account;
use App\Domain\Entity\ArticleDecision;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\ArticleDecisionRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ReadModel\Knowledge\ArticleDecisionDetails;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

/**
 * Read model of an article with what its reader may do: qualification transitions, edition,
 * decisions about its use (with their history, for those who edit or decide it).
 */
final readonly class KnowledgePresenter
{
    public const string WORKFLOW = 'knowledge_article';

    public function __construct(
        private KnowledgeAccess $knowledgeAccess,
        private WorkflowEngineInterface $workflow,
        private ArticleDecisionRepositoryInterface $decisions,
        private AccountRepositoryInterface $accounts,
    ) {}

    public function present(?Account $reader, KnowledgeArticle $article): KnowledgeArticleDetails
    {
        $canEdit = $this->knowledgeAccess->canEdit($reader, $article);
        $canDecideUse = $this->knowledgeAccess->canDecideUse($reader, $article);

        return KnowledgeArticleDetails::of(
            $article,
            $this->knowledgeAccess->allowedTransitions($reader, $article, $this->workflow->enabledTransitions(self::WORKFLOW, $article)),
            $canEdit,
            $canDecideUse,
            $canEdit || $canDecideUse ? array_map($this->decision(...), $this->decisions->ofArticle($article->id())) : [],
        );
    }

    private function decision(ArticleDecision $decision): ArticleDecisionDetails
    {
        try {
            $name = $this->accounts->get($decision->decidedBy())->displayName()->value();
        } catch (AccountNotFoundException) {
            $name = '';
        }

        return ArticleDecisionDetails::of($decision, $name);
    }
}
