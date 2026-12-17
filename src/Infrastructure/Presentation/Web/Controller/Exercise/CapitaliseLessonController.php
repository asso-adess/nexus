<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Exercise;

use App\Application\UseCase\Exercise\CapitaliseLesson\CapitaliseLessonRequest;
use App\Application\UseCase\Exercise\CapitaliseLesson\CapitaliseLessonUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Capitalises a lesson into a draft knowledge article (diffused to the structure), then opens it.
 */
#[IsGranted('ROLE_USER')]
final class CapitaliseLessonController extends AbstractController
{
    public function __construct(
        private readonly CapitaliseLessonUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/exercices/{exerciseId}/retex/{id}/capitalisation', name: 'exercise_capitalise_lesson', methods: ['POST'])]
    public function __invoke(string $exerciseId, string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('capitalise-'.$id, $request->request->getString('_token'))) {
            try {
                $article = $this->useCase->execute(new CapitaliseLessonRequest($this->currentUser->id(), $id, $request->request->getString('title'), 'structure'))->readModel;
                $this->addFlash('success', 'exercise.lesson.capitalised');

                return $this->redirectToRoute('knowledge_show', ['id' => $article->id]);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('exercise_show', ['id' => $exerciseId]);
    }
}
