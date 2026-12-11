<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Admin;

use App\Application\UseCase\Account\ResetSecondFactor\ResetSecondFactorRequest;
use App\Application\UseCase\Account\ResetSecondFactor\ResetSecondFactorUseCase;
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
 * A platform administrator removes the second factor of an account whose owner lost their device.
 */
#[IsGranted('ROLE_PLATFORM_ADMIN')]
final class ResetAccountSecondFactorController extends AbstractController
{
    public function __construct(
        private readonly ResetSecondFactorUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/admin/comptes/{id}/double-authentification/reinitialiser', name: 'admin_account_reset_second_factor', methods: ['POST'])]
    #[IsCsrfTokenValid(new Expression('"reset-second-factor-" ~ args["id"]'))]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        try {
            $this->useCase->execute(new ResetSecondFactorRequest($this->currentUser->id(), $id));
            $this->addFlash('success', 'admin.accounts.second_factor_reset');
        } catch (DomainException $exception) {
            $this->addFlash('error', $exception->getMessage());
        }

        return $this->redirectToRoute('admin_accounts', ['statut' => $request->query->getString('statut', 'active')]);
    }
}
