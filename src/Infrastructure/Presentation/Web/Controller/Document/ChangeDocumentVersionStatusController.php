<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Document;

use App\Application\UseCase\Document\ChangeDocumentVersionStatus\ChangeDocumentVersionStatusRequest;
use App\Application\UseCase\Document\ChangeDocumentVersionStatus\ChangeDocumentVersionStatusUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * An administrator of the structure approves, brings into force or archives a document version.
 */
#[IsGranted('ROLE_USER')]
final class ChangeDocumentVersionStatusController extends AbstractController
{
    public function __construct(
        private readonly ChangeDocumentVersionStatusUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/documents/{id}/versions/{versionId}/statut', name: 'document_version_status', methods: ['POST'])]
    public function __invoke(string $id, string $versionId, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('document-version-'.$versionId, $request->request->getString('_token'))) {
            $transition = $request->request->getString('transition');
            try {
                $this->useCase->execute(new ChangeDocumentVersionStatusRequest($this->currentUser->id(), $versionId, $transition));
                $this->addFlash('success', 'document.transition_done.'.$transition);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('document_show', ['id' => $id]);
    }
}
