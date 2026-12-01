<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Exercise;

use App\Application\UseCase\Exercise\ConductExercise\ConductExerciseRequest;
use App\Application\UseCase\Exercise\ConductExercise\ConductExerciseUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ConductExerciseController extends AbstractController
{
    public function __construct(
        private readonly ConductExerciseUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/exercices/{id}/conduite', name: 'exercise_conduct', methods: ['POST'])]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('conduct-'.$id, $request->request->getString('_token'))) {
            try {
                $transition = $request->request->getString('transition');
                $this->useCase->execute(new ConductExerciseRequest($this->currentUser->id(), $id, $transition));
                $this->addFlash('success', 'exercise.conducted.'.$transition);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('exercise_show', ['id' => $id]);
    }
}
