<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Exercise;

use App\Application\UseCase\Exercise\ListExercises\ListExercisesRequest;
use App\Application\UseCase\Exercise\ListExercises\ListExercisesUseCase;
use App\Application\UseCase\Exercise\PlanExercise\PlanExerciseRequest;
use App\Application\UseCase\Exercise\PlanExercise\PlanExerciseUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Exercise\ExerciseData;
use App\Infrastructure\Presentation\Web\Form\Exercise\ExerciseType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class StructureExercisesController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListExercisesUseCase $list,
        private readonly PlanExerciseUseCase $plan,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/exercices', name: 'structure_exercises', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        $board = $this->list->execute(new ListExercisesRequest($this->currentUser->id(), $id))->readModel;
        $data = new ExerciseData();
        $form = $this->createForm(ExerciseType::class, $data);
        $form->handleRequest($request);
        if ($board->canManage && $form->isSubmitted() && $form->isValid()) {
            try {
                $exercise = $this->plan->execute(new PlanExerciseRequest($this->currentUser->id(), $id, $data->title, $data->scenario, (string) $data->scheduledOn))->readModel;
                $this->addFlash('success', 'exercise.planned');

                return $this->redirectToRoute('exercise_show', ['id' => $exercise->id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('exercise/list.html.twig', ['structure' => $structure, 'board' => $board, 'form' => $form]);
    }
}
