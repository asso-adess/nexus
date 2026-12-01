<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Admin;

use App\Application\UseCase\Account\ReviewAccount\ReviewAccountRequest;
use App\Application\UseCase\Account\ReviewAccount\ReviewAccountUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_PLATFORM_ADMIN')]
final class ReviewAccountController extends AbstractController
{
    public function __construct(
        private readonly ReviewAccountUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/admin/comptes/{id}/{transition}', name: 'admin_account_review', methods: ['POST'], requirements: ['transition' => 'validate|reject|suspend|reinstate'])]
    #[IsCsrfTokenValid(new \Symfony\Component\ExpressionLanguage\Expression('"review-" ~ args["id"]'))]
    public function __invoke(string $id, string $transition, Request $request): RedirectResponse
    {
        try {
            $this->useCase->execute(new ReviewAccountRequest($this->currentUser->id(), $id, $transition));
            $this->addFlash('success', 'admin.accounts.reviewed.'.$transition);
        } catch (DomainException $exception) {
            $this->addFlash('error', $exception->getMessage());
        }

        return $this->redirectToRoute('admin_accounts', ['statut' => $request->query->getString('statut', 'pending')]);
    }
}
