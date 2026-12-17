<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Admin;

use App\Application\UseCase\Account\ListAccounts\ListAccountsRequest;
use App\Application\UseCase\Account\ListAccounts\ListAccountsUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Back office: accounts waiting for a human validation, and the others.
 */
#[IsGranted('ROLE_PLATFORM_ADMIN')]
final class AccountsController extends AbstractController
{
    public function __construct(
        private readonly ListAccountsUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/admin/comptes', name: 'admin_accounts', methods: ['GET'])]
    public function __invoke(Request $request): Response
    {
        $status = $request->query->getString('statut', 'pending');

        return $this->render('admin/accounts.html.twig', [
            'status' => $status,
            'accounts' => $this->useCase->execute(new ListAccountsRequest($this->currentUser->id(), $status))->readModel,
        ]);
    }
}
