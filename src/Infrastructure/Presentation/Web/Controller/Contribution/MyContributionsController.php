<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Contribution;

use App\Application\UseCase\Contribution\DeclareContribution\DeclareContributionRequest;
use App\Application\UseCase\Contribution\DeclareContribution\DeclareContributionUseCase;
use App\Application\UseCase\Contribution\ListMyContributions\ListMyContributionsRequest;
use App\Application\UseCase\Contribution\ListMyContributions\ListMyContributionsUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Contribution\ContributionData;
use App\Infrastructure\Presentation\Web\Form\Contribution\ContributionType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * A volunteer's contributions and the form declaring one for a mission they are assigned to.
 */
#[IsGranted('ROLE_USER')]
final class MyContributionsController extends AbstractController
{
    public function __construct(
        private readonly ListMyContributionsUseCase $list,
        private readonly DeclareContributionUseCase $declare,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/mon-espace/contributions', name: 'my_contributions', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $mine = $this->list->execute(new ListMyContributionsRequest($this->currentUser->id()))->readModel;
        $missions = [];
        foreach ($mine->assignedMissions as $mission) {
            $missions[$mission->title] = $mission->id;
        }

        $data = new ContributionData();
        $form = $this->createForm(ContributionType::class, $data, ['missions' => $missions]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->declare->execute(new DeclareContributionRequest($this->currentUser->id(), (string) $data->mission, (int) $data->minutes, $data->description));
                $this->addFlash('success', 'contribution.declared');

                return $this->redirectToRoute('my_contributions');
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('contribution/mine.html.twig', ['mine' => $mine, 'form' => $form]);
    }
}
