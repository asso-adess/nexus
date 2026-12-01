<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use App\Application\UseCase\Ai\SuggestSummary\SuggestSummaryRequest;
use App\Application\UseCase\Ai\SuggestSummary\SuggestSummaryUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class SuggestSummaryController extends AbstractController
{
    public function __construct(
        private readonly SuggestSummaryUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/connaissances/{id}/suggestion-ia', name: 'knowledge_suggest_summary', methods: ['POST'])]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('suggest-'.$id, $request->request->getString('_token'))) {
            try {
                $this->useCase->execute(new SuggestSummaryRequest($this->currentUser->id(), $id));
                $this->addFlash('success', 'ai.suggested');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('knowledge_show', ['id' => $id]);
    }
}
