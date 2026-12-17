<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Decision;

use App\Application\UseCase\Decision\ListStructureDecisions\ListStructureDecisionsRequest;
use App\Application\UseCase\Decision\ListStructureDecisions\ListStructureDecisionsUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * The history of the membership and habilitation decisions of a structure (administrators).
 */
#[IsGranted('ROLE_USER')]
final class StructureDecisionsController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListStructureDecisionsUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/historique', name: 'structure_decisions', methods: ['GET'])]
    public function __invoke(string $id): Response
    {
        $decisions = $this->useCase->execute(new ListStructureDecisionsRequest($this->currentUser->id(), $id))->readModel;

        return $this->render('decision/structure.html.twig', [
            'structure' => $this->getStructure->execute(new GetStructureRequest($id))->readModel,
            'decisions' => $decisions,
        ]);
    }
}
