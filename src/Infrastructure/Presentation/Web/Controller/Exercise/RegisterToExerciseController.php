<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Exercise;

use App\Application\UseCase\Exercise\RegisterToExercise\RegisterToExerciseRequest;
use App\Application\UseCase\Exercise\RegisterToExercise\RegisterToExerciseUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class RegisterToExerciseController extends AbstractController
{
    public function __construct(
        private readonly RegisterToExerciseUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/exercices/{id}/inscription', name: 'exercise_register', methods: ['POST'])]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('register-'.$id, $request->request->getString('_token'))) {
            try {
                $this->useCase->execute(new RegisterToExerciseRequest($this->currentUser->id(), $id));
                $this->addFlash('success', 'exercise.registered');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('exercise_show', ['id' => $id]);
    }
}
