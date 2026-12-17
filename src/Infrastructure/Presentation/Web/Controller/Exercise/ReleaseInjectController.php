<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Exercise;

use App\Application\UseCase\Exercise\ReleaseInject\ReleaseInjectRequest;
use App\Application\UseCase\Exercise\ReleaseInject\ReleaseInjectUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ReleaseInjectController extends AbstractController
{
    public function __construct(
        private readonly ReleaseInjectUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/exercices/{exerciseId}/injects/{id}/declenchement', name: 'exercise_release_inject', methods: ['POST'])]
    public function __invoke(string $exerciseId, string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('release-'.$id, $request->request->getString('_token'))) {
            try {
                $this->useCase->execute(new ReleaseInjectRequest($this->currentUser->id(), $id));
                $this->addFlash('success', 'exercise.inject.released');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('exercise_show', ['id' => $exerciseId]);
    }
}
