<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Mission;

use App\Application\UseCase\Mission\ApplyToMission\ApplyToMissionRequest;
use App\Application\UseCase\Mission\ApplyToMission\ApplyToMissionUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ApplyToMissionController extends AbstractController
{
    public function __construct(
        private readonly ApplyToMissionUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/missions/{id}/candidature', name: 'mission_apply', methods: ['POST'])]
    #[IsCsrfTokenValid(new \Symfony\Component\ExpressionLanguage\Expression('"apply-mission-" ~ args["id"]'))]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        try {
            $this->useCase->execute(new ApplyToMissionRequest($this->currentUser->id(), $id));
            $this->addFlash('success', 'mission.applied');
        } catch (DomainException $exception) {
            $this->addFlash('error', $exception->getMessage());
        }

        return $this->redirectToRoute('project_show', ['id' => $request->request->getString('project')]);
    }
}
