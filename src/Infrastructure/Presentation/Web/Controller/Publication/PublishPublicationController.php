<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\PublishPublication\PublishPublicationRequest;
use App\Application\UseCase\Publication\PublishPublication\PublishPublicationUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class PublishPublicationController extends AbstractController
{
    public function __construct(
        private readonly PublishPublicationUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{structureId}/publications/{id}/publication', name: 'publication_publish', methods: ['POST'])]
    public function __invoke(string $structureId, string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('publish-'.$id, $request->request->getString('_token'))) {
            try {
                $this->useCase->execute(new PublishPublicationRequest($this->currentUser->id(), $id));
                $this->addFlash('success', 'publication.published');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('structure_publications', ['id' => $structureId]);
    }
}
