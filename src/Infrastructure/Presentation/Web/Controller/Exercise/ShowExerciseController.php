<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Exercise;

use App\Application\UseCase\Exercise\GetExercise\GetExerciseRequest;
use App\Application\UseCase\Exercise\GetExercise\GetExerciseUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ShowExerciseController extends AbstractController
{
    public function __construct(
        private readonly GetExerciseUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/exercices/{id}', name: 'exercise_show', methods: ['GET'])]
    public function __invoke(string $id): Response
    {
        return $this->render('exercise/show.html.twig', ['exercise' => $this->useCase->execute(new GetExerciseRequest($this->currentUser->id(), $id))->readModel]);
    }
}
