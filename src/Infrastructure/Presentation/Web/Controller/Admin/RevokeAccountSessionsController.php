<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Admin;

use App\Application\UseCase\Account\RevokeSessions\RevokeSessionsRequest;
use App\Application\UseCase\Account\RevokeSessions\RevokeSessionsUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * A platform administrator closes every open session of an account.
 */
#[IsGranted('ROLE_PLATFORM_ADMIN')]
final class RevokeAccountSessionsController extends AbstractController
{
    public function __construct(
        private readonly RevokeSessionsUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/admin/comptes/{id}/sessions/fermer', name: 'admin_account_revoke_sessions', methods: ['POST'])]
    #[IsCsrfTokenValid(new Expression('"revoke-sessions-" ~ args["id"]'))]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        try {
            $this->useCase->execute(new RevokeSessionsRequest($this->currentUser->id(), $id));
            $this->addFlash('success', 'admin.accounts.sessions_revoked');
        } catch (DomainException $exception) {
            $this->addFlash('error', $exception->getMessage());
        }

        return $this->redirectToRoute('admin_accounts', ['statut' => $request->query->getString('statut', 'active')]);
    }
}
