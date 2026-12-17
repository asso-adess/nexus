<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\MovePublication\MovePublicationRequest;
use App\Application\UseCase\Publication\MovePublication\MovePublicationUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Editorial workflow buttons of the publications pages (submit, publish, schedule, unpublish...).
 */
#[IsGranted('ROLE_USER')]
final class MovePublicationController extends AbstractController
{
    public function __construct(
        private readonly MovePublicationUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{structureId}/publications/{id}/transitions/{transition}', name: 'publication_move', requirements: ['transition' => '[a-z_]+'], methods: ['POST'])]
    public function __invoke(string $structureId, string $id, string $transition, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('move-'.$id, $request->request->getString('_token'))) {
            $publishAt = $request->request->getString('publishAt');
            try {
                $this->useCase->execute(new MovePublicationRequest($this->currentUser->id(), $id, $transition, '' === $publishAt ? null : $publishAt));
                $this->addFlash('success', 'publication.moved.'.$transition);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirect($request->request->getString('_back') ?: $this->generateUrl('structure_publications', ['id' => $structureId]));
    }
}
