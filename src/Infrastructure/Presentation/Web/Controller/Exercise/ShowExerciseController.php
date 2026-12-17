<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Exercise;

use App\Application\UseCase\Exercise\GetExercise\GetExerciseRequest;
use App\Application\UseCase\Exercise\GetExercise\GetExerciseUseCase;
use App\Application\UseCase\Exercise\ScheduleInject\ScheduleInjectRequest;
use App\Application\UseCase\Exercise\ScheduleInject\ScheduleInjectUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Exercise\InjectData;
use App\Infrastructure\Presentation\Web\Form\Exercise\InjectType;
use App\Infrastructure\Presentation\Web\Form\Exercise\LessonData;
use App\Infrastructure\Presentation\Web\Form\Exercise\LessonType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * An exercise: scenario, participants, injects, timeline; coordinators schedule injects here.
 */
#[IsGranted('ROLE_USER')]
final class ShowExerciseController extends AbstractController
{
    public function __construct(
        private readonly GetExerciseUseCase $get,
        private readonly ScheduleInjectUseCase $schedule,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/exercices/{id}', name: 'exercise_show', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $exercise = $this->get->execute(new GetExerciseRequest($this->currentUser->id(), $id))->readModel;
        $data = new InjectData();
        $form = $this->createForm(InjectType::class, $data);
        $form->handleRequest($request);
        if ($exercise->canManage && $form->isSubmitted() && $form->isValid()) {
            try {
                $this->schedule->execute(new ScheduleInjectRequest($this->currentUser->id(), $id, $data->title, $data->message, (int) $data->offsetMinutes));
                $this->addFlash('success', 'exercise.inject.scheduled');

                return $this->redirectToRoute('exercise_show', ['id' => $id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('exercise/show.html.twig', [
            'exercise' => $exercise,
            'form' => $form,
            'lessonForm' => $this->createForm(LessonType::class, new LessonData(), ['action' => $this->generateUrl('exercise_record_lesson', ['id' => $id])]),
        ]);
    }
}
