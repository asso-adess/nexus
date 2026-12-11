<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Ai;

use App\Application\UseCase\Ai\GetAiUsage\GetAiUsageRequest;
use App\Application\UseCase\Ai\GetAiUsage\GetAiUsageUseCase;
use App\Application\UseCase\Ai\SetAiBudget\SetAiBudgetRequest;
use App\Application\UseCase\Ai\SetAiBudget\SetAiBudgetUseCase;
use App\Application\UseCase\Ai\SwitchAi\SwitchAiRequest;
use App\Application\UseCase\Ai\SwitchAi\SwitchAiUseCase;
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
 * AI budget and usage log of a structure; platform administrators change the budget and activate
 * or deactivate AI processing for the structure here.
 */
#[IsGranted('ROLE_USER')]
final class StructureAiUsageController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly GetAiUsageUseCase $usage,
        private readonly SetAiBudgetUseCase $setBudget,
        private readonly SwitchAiUseCase $switchAi,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/ia', name: 'structure_ai_usage', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        if ($request->isMethod('POST') && $request->request->has('enabled') && $this->isCsrfTokenValid('ai-activation-'.$id, $request->request->getString('_token'))) {
            try {
                $enabled = '1' === $request->request->getString('enabled');
                $this->switchAi->execute(new SwitchAiRequest($this->currentUser->id(), $id, $enabled));
                $this->addFlash('success', $enabled ? 'ai.budget.activated' : 'ai.budget.deactivated');

                return $this->redirectToRoute('structure_ai_usage', ['id' => $id]);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        } elseif ($request->isMethod('POST') && $this->isCsrfTokenValid('ai-budget-'.$id, $request->request->getString('_token'))) {
            try {
                $this->setBudget->execute(new SetAiBudgetRequest($this->currentUser->id(), $id, $request->request->getInt('monthlyUnits')));
                $this->addFlash('success', 'ai.budget.saved');

                return $this->redirectToRoute('structure_ai_usage', ['id' => $id]);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('ai/usage.html.twig', ['structure' => $structure, 'report' => $this->usage->execute(new GetAiUsageRequest($this->currentUser->id(), $id))->readModel]);
    }
}
