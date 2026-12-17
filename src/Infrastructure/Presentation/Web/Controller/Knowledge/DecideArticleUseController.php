<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use App\Application\UseCase\Knowledge\DecideArticleUse\DecideArticleUseRequest;
use App\Application\UseCase\Knowledge\DecideArticleUse\DecideArticleUseUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class DecideArticleUseController extends AbstractController
{
    public function __construct(
        private readonly DecideArticleUseUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/connaissances/{id}/decisions', name: 'knowledge_decide_use', methods: ['POST'])]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('use-'.$id, $request->request->getString('_token'))) {
            try {
                $decision = $request->request->getString('decision');
                $this->useCase->execute(new DecideArticleUseRequest($this->currentUser->id(), $id, $decision));
                $this->addFlash('success', 'knowledge.use.done.'.$decision);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('knowledge_show', ['id' => $id]);
    }
}
