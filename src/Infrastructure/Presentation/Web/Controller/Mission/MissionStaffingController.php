<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Mission;

use App\Application\UseCase\Mission\AssignVolunteer\AssignVolunteerRequest;
use App\Application\UseCase\Mission\AssignVolunteer\AssignVolunteerUseCase;
use App\Application\UseCase\Mission\GetMissionStaffing\GetMissionStaffingRequest;
use App\Application\UseCase\Mission\GetMissionStaffing\GetMissionStaffingUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Coordinators: who applied to a mission, who could do it, and assignment.
 */
#[IsGranted('ROLE_USER')]
final class MissionStaffingController extends AbstractController
{
    public function __construct(
        private readonly GetMissionStaffingUseCase $staffing,
        private readonly AssignVolunteerUseCase $assign,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/missions/{id}', name: 'mission_staffing', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('assign-'.$id, $request->request->getString('_token'))) {
            try {
                $this->assign->execute(new AssignVolunteerRequest($this->currentUser->id(), $id, $request->request->getString('account')));
                $this->addFlash('success', 'mission.assigned');

                return $this->redirectToRoute('mission_staffing', ['id' => $id]);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('mission/staffing.html.twig', ['staffing' => $this->staffing->execute(new GetMissionStaffingRequest($this->currentUser->id(), $id))->readModel]);
    }
}
