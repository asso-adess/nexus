<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Study;

use App\Application\UseCase\Study\AddStudyContributor\AddStudyContributorRequest;
use App\Application\UseCase\Study\AddStudyContributor\AddStudyContributorUseCase;
use App\Application\UseCase\Study\MoveStudy\MoveStudyRequest;
use App\Application\UseCase\Study\MoveStudy\MoveStudyUseCase;
use App\Application\UseCase\Study\PublishStudy\PublishStudyRequest;
use App\Application\UseCase\Study\PublishStudy\PublishStudyUseCase;
use App\Application\UseCase\Study\WriteStudyAnalysis\WriteStudyAnalysisRequest;
use App\Application\UseCase\Study\WriteStudyAnalysis\WriteStudyAnalysisUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Forms of the study page: invite a contributor, write the analysis, review, publish.
 */
#[IsGranted('ROLE_USER')]
final class StudyActionController extends AbstractController
{
    public function __construct(
        private readonly AddStudyContributorUseCase $addContributor,
        private readonly WriteStudyAnalysisUseCase $writeAnalysis,
        private readonly MoveStudyUseCase $move,
        private readonly PublishStudyUseCase $publish,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/etudes/{id}/{action}', name: 'study_action', requirements: ['action' => 'contributeurs|analyse|transition|publication'], methods: ['POST'])]
    public function __invoke(string $id, string $action, Request $request): RedirectResponse
    {
        if ($this->isCsrfTokenValid('study-'.$id, $request->request->getString('_token'))) {
            $actor = $this->currentUser->id();
            try {
                match ($action) {
                    'contributeurs' => $this->addContributor->execute(new AddStudyContributorRequest($actor, $id, $request->request->getString('email'))),
                    'analyse' => $this->writeAnalysis->execute(new WriteStudyAnalysisRequest($actor, $id, $request->request->getString('analysis'))),
                    'transition' => $this->move->execute(new MoveStudyRequest($actor, $id, $request->request->getString('transition'))),
                    default => $this->publish->execute(new PublishStudyRequest($actor, $id, $request->request->getString('level', 'members'))),
                };
                $this->addFlash('success', 'study.saved');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('study_show', ['id' => $id]);
    }
}
