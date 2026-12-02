<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\TranslatePublication\TranslatePublicationRequest;
use App\Application\UseCase\Publication\TranslatePublication\TranslatePublicationUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * A coordinator starts the translation of an article, then revises it on its own page.
 */
#[IsGranted('ROLE_USER')]
final class TranslatePublicationController extends AbstractController
{
    public function __construct(
        private readonly TranslatePublicationUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{structureId}/publications/{id}/translations', name: 'publication_translate', methods: ['POST'])]
    public function __invoke(string $structureId, string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('translate-'.$id, $request->request->getString('_token'))) {
            try {
                $translation = $this->useCase->execute(new TranslatePublicationRequest($this->currentUser->id(), $id, $request->request->getString('language'), $request->request->getString('title')))->readModel;
                $this->addFlash('success', 'publication.translated');

                return $this->redirectToRoute('publication_edit', ['structureId' => $structureId, 'id' => $translation->id]);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('publication_edit', ['structureId' => $structureId, 'id' => $id]);
    }
}
