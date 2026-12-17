<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Contribution;

use App\Application\UseCase\Contribution\ListPendingContributions\ListPendingContributionsRequest;
use App\Application\UseCase\Contribution\ListPendingContributions\ListPendingContributionsUseCase;
use App\Application\UseCase\Contribution\ReviewContribution\ReviewContributionRequest;
use App\Application\UseCase\Contribution\ReviewContribution\ReviewContributionUseCase;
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
 * Coordinators: contributions of the structure waiting for review.
 */
#[IsGranted('ROLE_USER')]
final class ReviewContributionsController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListPendingContributionsUseCase $pending,
        private readonly ReviewContributionUseCase $review,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/contributions', name: 'structure_contributions', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('review-contribution-'.$id, $request->request->getString('_token'))) {
            try {
                $decision = $request->request->getString('decision');
                $this->review->execute(new ReviewContributionRequest($this->currentUser->id(), $request->request->getString('contribution'), $decision));
                $this->addFlash('success', 'contribution.reviewed.'.$decision);

                return $this->redirectToRoute('structure_contributions', ['id' => $id]);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('contribution/review.html.twig', [
            'structure' => $structure,
            'contributions' => $this->pending->execute(new ListPendingContributionsRequest($this->currentUser->id(), $id))->readModel,
        ]);
    }
}
