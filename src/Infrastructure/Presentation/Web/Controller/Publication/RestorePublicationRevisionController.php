<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\RestorePublicationRevision\RestorePublicationRevisionRequest;
use App\Application\UseCase\Publication\RestorePublicationRevision\RestorePublicationRevisionUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class RestorePublicationRevisionController extends AbstractController
{
    public function __construct(
        private readonly RestorePublicationRevisionUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{structureId}/publications/{id}/revisions/{number}', name: 'publication_restore', requirements: ['number' => '\d+'], methods: ['POST'])]
    public function __invoke(string $structureId, string $id, int $number, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('restore-'.$id, $request->request->getString('_token'))) {
            try {
                $this->useCase->execute(new RestorePublicationRevisionRequest($this->currentUser->id(), $id, $number));
                $this->addFlash('success', 'publication.restored');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('publication_edit', ['structureId' => $structureId, 'id' => $id]);
    }
}
