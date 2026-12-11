<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\CapitaliseLesson;

use App\Application\Service\Exercise\ExerciseAccess;
use App\Application\Service\Knowledge\KnowledgePresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\Activation\ComponentClosedException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\Exercise\LessonAlreadyCapitalisedException;
use App\Domain\Exception\Exercise\LessonNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\ValueObject\Exercise\LessonId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;

/**
 * A coordinator capitalises a lesson into a draft knowledge article of the exercise's structure,
 * which then follows the qualification workflow like any other article.
 *
 * @implements UseCaseInterface<CapitaliseLessonRequest, CapitaliseLessonResponse>
 */
final readonly class CapitaliseLessonUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ExerciseAccess $exerciseAccess,
        private ExerciseRepositoryInterface $exercises,
        private KnowledgeArticleRepositoryInterface $articles,
        private KnowledgePresenter $presenter,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
        private TransactionInterface $transaction,
    ) {}

    /**
     * @param CapitaliseLessonRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws LessonNotFoundException
     * @throws ExerciseNotFoundException
     * @throws LessonAlreadyCapitalisedException
     * @throws ComponentClosedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): CapitaliseLessonResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $lesson = $this->exercises->getLesson(LessonId::make($request->lessonId));
        } catch (InvalidValueException) {
            throw LessonNotFoundException::withId($request->lessonId);
        }
        $exercise = $this->exerciseAccess->load($actor, $lesson->exerciseId()->value(), HabilitationRole::Coordinator);

        $article = new KnowledgeArticle(
            KnowledgeArticleId::make($this->idGenerator->generate()),
            $exercise->structureId(),
            $actor->id(),
            new Label($request->title, 120),
            new Text($lesson->content()->value()."\n\n".\sprintf('RETEX : %s (%s)', $exercise->title()->value(), $exercise->scheduledOn()->value())),
            DiffusionLevel::tryFrom($request->level) ?? throw new InvalidValueException('Unknown diffusion level.'),
            $this->clock->now(),
        );
        $lesson->capitaliseAs($article->id());
        $this->transaction->run(function () use ($article, $lesson): void {
            $this->articles->save($article);
            $this->exercises->saveLesson($lesson);
        });

        return new CapitaliseLessonResponse($this->presenter->present($actor, $article));
    }
}
