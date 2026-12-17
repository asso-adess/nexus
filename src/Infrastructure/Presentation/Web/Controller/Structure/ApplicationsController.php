<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Structure;

use App\Application\UseCase\Membership\DecideApplication\DecideApplicationRequest;
use App\Application\UseCase\Membership\DecideApplication\DecideApplicationUseCase;
use App\Application\UseCase\Membership\ListApplications\ListApplicationsRequest;
use App\Application\UseCase\Membership\ListApplications\ListApplicationsUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Pending membership applications of a structure, decided by its administrators.
 */
#[IsGranted('ROLE_USER')]
final class ApplicationsController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListApplicationsUseCase $list,
        private readonly DecideApplicationUseCase $decide,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/adhesions', name: 'structure_applications', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('decide-'.$id, $request->request->getString('_token'))) {
            try {
                $decision = $request->request->getString('decision');
                $this->decide->execute(new DecideApplicationRequest($this->currentUser->id(), $request->request->getString('application'), $decision));
                $this->addFlash('success', 'membership.decided.'.$decision);

                return $this->redirectToRoute('structure_applications', ['id' => $id]);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('structure/applications.html.twig', [
            'structure' => $structure,
            'applications' => $this->list->execute(new ListApplicationsRequest($this->currentUser->id(), $id, 'pending'))->readModel,
        ]);
    }
}
