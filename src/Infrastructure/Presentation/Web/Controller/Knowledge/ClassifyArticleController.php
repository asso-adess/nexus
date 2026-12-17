<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use App\Application\UseCase\Knowledge\ClassifyArticle\ClassifyArticleRequest;
use App\Application\UseCase\Knowledge\ClassifyArticle\ClassifyArticleUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ClassifyArticleController extends AbstractController
{
    public function __construct(
        private readonly ClassifyArticleUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/connaissances/{id}/thematiques', name: 'knowledge_classify', methods: ['POST'])]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('classify-'.$id, $request->request->getString('_token'))) {
            try {
                $themes = array_values(array_filter($request->request->all('themes'), \is_string(...)));
                $this->useCase->execute(new ClassifyArticleRequest($this->currentUser->id(), $id, $themes));
                $this->addFlash('success', 'knowledge.classified');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('knowledge_show', ['id' => $id]);
    }
}
