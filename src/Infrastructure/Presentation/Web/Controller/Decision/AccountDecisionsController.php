<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Decision;

use App\Application\UseCase\Decision\ListAccountDecisions\ListAccountDecisionsRequest;
use App\Application\UseCase\Decision\ListAccountDecisions\ListAccountDecisionsUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Every decision about an account (the person concerned and platform administrators).
 */
#[IsGranted('ROLE_USER')]
final class AccountDecisionsController extends AbstractController
{
    public function __construct(
        private readonly ListAccountDecisionsUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/comptes/{id}/historique', name: 'account_decisions', methods: ['GET'])]
    public function __invoke(string $id): Response
    {
        return $this->render('decision/account.html.twig', [
            'decisions' => $this->useCase->execute(new ListAccountDecisionsRequest($this->currentUser->id(), $id))->readModel,
        ]);
    }
}
