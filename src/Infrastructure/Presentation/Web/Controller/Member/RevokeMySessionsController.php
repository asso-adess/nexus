<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Member;

use App\Application\UseCase\Account\RevokeSessions\RevokeSessionsRequest;
use App\Application\UseCase\Account\RevokeSessions\RevokeSessionsUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * "Sign out of all my devices": closes every open session of the member, this one included.
 */
#[IsGranted('ROLE_USER')]
final class RevokeMySessionsController extends AbstractController
{
    public function __construct(
        private readonly RevokeSessionsUseCase $useCase,
        private readonly CurrentUser $currentUser,
        private readonly Security $security,
    ) {}

    #[Route('/mon-espace/sessions/fermer', name: 'my_sessions_revoke', methods: ['POST'])]
    #[IsCsrfTokenValid('revoke-my-sessions')]
    public function __invoke(): RedirectResponse
    {
        try {
            $this->useCase->execute(new RevokeSessionsRequest($this->currentUser->id(), $this->currentUser->id()));
        } catch (DomainException $exception) {
            $this->addFlash('error', $exception->getMessage());

            return $this->redirectToRoute('my_space');
        }
        $this->security->logout(false);

        return $this->redirectToRoute('login');
    }
}
