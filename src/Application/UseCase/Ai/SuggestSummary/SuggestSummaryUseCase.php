<?php

declare(strict_types=1);

namespace App\Application\UseCase\Ai\SuggestSummary;

use App\Application\Service\Ai\UsageMeter;
use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\AiSuggestion;
use App\Domain\Exception\Ai\AiBudgetExhaustedException;
use App\Domain\Exception\Ai\AiNotActivatedException;
use App\Domain\Exception\Ai\ConfidentialContentException;
use App\Domain\Exception\Ai\LanguageModelUnavailableException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Ai\LanguageModelInterface;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\AiSuggestionRepositoryInterface;
use App\Domain\ReadModel\Ai\SuggestionDetails;
use App\Domain\ValueObject\Ai\AiSuggestionId;
use App\Domain\ValueObject\Ai\Prompt;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;

/**
 * The author or a coordinator asks a language model to suggest a summary of an article, within the
 * monthly AI budget of its structure, once AI processing is activated for it. The cost of the text
 * sent is checked against the budget left before sending. The suggestion is stored as a proposal (the article does not
 * change) and the usage is logged.
 *
 * @implements UseCaseInterface<SuggestSummaryRequest, SuggestSummaryResponse>
 */
final readonly class SuggestSummaryUseCase implements UseCaseInterface
{
    private const string INSTRUCTION = 'Summarise the following text in at most three sentences, in the language of the text. Answer with the summary only.';

    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
        private LanguageModelInterface $languageModel,
        private AiSuggestionRepositoryInterface $suggestions,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
        private UsageMeter $meter,
        private TransactionInterface $transaction,
    ) {}

    /**
     * @param SuggestSummaryRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ConfidentialContentException
     * @throws KnowledgeArticleNotFoundException
     * @throws LanguageModelUnavailableException
     * @throws AiBudgetExhaustedException
     * @throws AiNotActivatedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): SuggestSummaryResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $article = $this->knowledgeAccess->load($actor, $request->articleId);
        if (!$this->knowledgeAccess->canEdit($actor, $article)) {
            throw ActionNotAllowedException::missingRole('coordinator');
        }
        if (DiffusionLevel::Public !== $article->level()) {
            throw ConfidentialContentException::notPublic();
        }
        if (!$article->mayBeProcessedByAi()) {
            throw ConfidentialContentException::processingNotAllowed();
        }

        if (!$this->languageModel->isEnabled()) {
            throw LanguageModelUnavailableException::disabled();
        }
        $text = $article->title()->value()."\n\n".$article->content()->value();
        $allowance = $this->meter->allowance($article->structureId(), Prompt::estimateInputUnits(self::INSTRUCTION, $text), 400);
        $completion = $this->languageModel->complete(new Prompt(self::INSTRUCTION, $text, $allowance));
        $suggestion = new AiSuggestion(
            AiSuggestionId::make($this->idGenerator->generate()),
            $article->id(),
            $article->structureId(),
            $actor->id(),
            new Text(mb_substr($completion->text, 0, 2000)),
            new Label(mb_substr($completion->provider, 0, 120), 120),
            $this->clock->now(),
        );
        $this->transaction->run(function () use ($suggestion, $article, $actor, $completion): void {
            $this->suggestions->save($suggestion);
            $this->meter->record($article->structureId(), $actor->id(), 'summary', $completion);
        });

        return new SuggestSummaryResponse(SuggestionDetails::of($suggestion));
    }
}
