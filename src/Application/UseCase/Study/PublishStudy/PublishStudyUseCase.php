<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\PublishStudy;

use App\Application\Service\Knowledge\KnowledgePresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\Service\Study\StudyAccess;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Study\StudyNotFoundException;
use App\Domain\Exception\Workflow\TransitionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\Port\Repository\StudyRepositoryInterface;
use App\Domain\Port\Workflow\WorkflowEngineInterface;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;

/**
 * A coordinator publishes a validated study as a knowledge article written by its lead. The study
 * was already checked by a human reviewer, so the article is published as validated.
 *
 * @implements UseCaseInterface<PublishStudyRequest, PublishStudyResponse>
 */
final readonly class PublishStudyUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StudyAccess $studyAccess,
        private StudyRepositoryInterface $studies,
        private KnowledgeArticleRepositoryInterface $articles,
        private WorkflowEngineInterface $workflow,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
        private TransactionInterface $transaction,
    ) {}

    /**
     * @param PublishStudyRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StudyNotFoundException
     * @throws TransitionNotAllowedException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): PublishStudyResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $study = $this->studyAccess->load($actor, $request->studyId);
        $this->accessControl->require($actor, $study->structureId(), HabilitationRole::Coordinator);
        $level = DiffusionLevel::tryFrom($request->level) ?? throw new InvalidValueException('Unknown diffusion level.');
        $this->workflow->apply(StudyAccess::WORKFLOW, $study, 'publish');

        $now = $this->clock->now();
        $article = new KnowledgeArticle(
            KnowledgeArticleId::make($this->idGenerator->generate()),
            $study->structureId(),
            $study->leadId(),
            new Label(mb_substr($study->title()->value(), 0, 120), 120),
            new Text($study->problem()->value()."\n\n".($study->analysis()?->value() ?? ''), 20000),
            $level,
            $now,
        );
        $this->workflow->apply(KnowledgePresenter::WORKFLOW, $article, 'submit');
        $this->workflow->apply(KnowledgePresenter::WORKFLOW, $article, 'validate');
        $study->publishedAs($article->id(), $now);
        $this->transaction->run(function () use ($article, $study): void {
            $this->articles->save($article);
            $this->studies->save($study);
        });

        return new PublishStudyResponse($this->studyAccess->present($actor, $study));
    }
}
