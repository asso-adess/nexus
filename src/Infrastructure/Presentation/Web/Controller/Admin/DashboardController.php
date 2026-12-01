<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Admin;

use App\Application\UseCase\Admin\GetDashboard\GetDashboardRequest;
use App\Application\UseCase\Admin\GetDashboard\GetDashboardUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_PLATFORM_ADMIN')]
final class DashboardController extends AbstractController
{
    public function __construct(
        private readonly GetDashboardUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/admin', name: 'admin_dashboard', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'dashboard' => $this->useCase->execute(new GetDashboardRequest($this->currentUser->id()))->readModel,
        ]);
    }
}
