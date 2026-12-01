<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use App\Application\UseCase\Ai\DecideSuggestion\DecideSuggestionRequest;
use App\Application\UseCase\Ai\DecideSuggestion\DecideSuggestionUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class DecideSuggestionController extends AbstractController
{
    public function __construct(
        private readonly DecideSuggestionUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/connaissances/{articleId}/suggestions-ia/{id}', name: 'knowledge_decide_suggestion', methods: ['POST'])]
    public function __invoke(string $articleId, string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('decide-'.$id, $request->request->getString('_token'))) {
            try {
                $accept = 'accept' === $request->request->getString('decision');
                $this->useCase->execute(new DecideSuggestionRequest($this->currentUser->id(), $id, $accept));
                $this->addFlash('success', $accept ? 'ai.accepted' : 'ai.rejected');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('knowledge_show', ['id' => $articleId]);
    }
}
