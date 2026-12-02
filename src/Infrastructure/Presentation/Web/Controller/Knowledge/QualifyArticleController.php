<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use App\Application\UseCase\Knowledge\QualifyArticle\QualifyArticleRequest;
use App\Application\UseCase\Knowledge\QualifyArticle\QualifyArticleUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class QualifyArticleController extends AbstractController
{
    public function __construct(
        private readonly QualifyArticleUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/connaissances/{id}/qualification', name: 'knowledge_qualify', methods: ['POST'])]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('qualify-'.$id, $request->request->getString('_token'))) {
            try {
                $transition = $request->request->getString('transition');
                $this->useCase->execute(new QualifyArticleRequest($this->currentUser->id(), $id, $transition));
                $this->addFlash('success', 'knowledge.qualified.'.$transition);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('knowledge_show', ['id' => $id]);
    }
}
