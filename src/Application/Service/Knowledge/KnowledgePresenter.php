<?php

declare(strict_types=1);

namespace App\Application\Service\Knowledge;

use App\Domain\Entity\Account;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

/**
 * Read model of an article with what its reader may do: qualification transitions, edition.
 */
final readonly class KnowledgePresenter
{
    public const string WORKFLOW = 'knowledge_article';

    public function __construct(
        private KnowledgeAccess $knowledgeAccess,
        private WorkflowEngineInterface $workflow,
    ) {}

    public function present(?Account $reader, KnowledgeArticle $article): KnowledgeArticleDetails
    {
        return KnowledgeArticleDetails::of(
            $article,
            $this->knowledgeAccess->allowedTransitions($reader, $article, $this->workflow->enabledTransitions(self::WORKFLOW, $article)),
            $this->knowledgeAccess->canEdit($reader, $article),
        );
    }
}
