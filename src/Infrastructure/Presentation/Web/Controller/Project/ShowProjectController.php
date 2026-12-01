<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Project;

use App\Application\UseCase\Mission\ListProjectMissions\ListProjectMissionsRequest;
use App\Application\UseCase\Mission\ListProjectMissions\ListProjectMissionsUseCase;
use App\Application\UseCase\Mission\PublishMission\PublishMissionRequest;
use App\Application\UseCase\Mission\PublishMission\PublishMissionUseCase;
use App\Application\UseCase\Project\GetProject\GetProjectRequest;
use App\Application\UseCase\Project\GetProject\GetProjectUseCase;
use App\Application\UseCase\Skill\ListSkills\ListSkillsRequest;
use App\Application\UseCase\Skill\ListSkills\ListSkillsUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Mission\MissionData;
use App\Infrastructure\Presentation\Web\Form\Mission\MissionType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * A project, its missions, and the form publishing one (coordinators).
 */
#[IsGranted('ROLE_USER')]
final class ShowProjectController extends AbstractController
{
    public function __construct(
        private readonly GetProjectUseCase $getProject,
        private readonly ListProjectMissionsUseCase $missions,
        private readonly PublishMissionUseCase $publish,
        private readonly ListSkillsUseCase $skills,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/projets/{id}', name: 'project_show', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $project = $this->getProject->execute(new GetProjectRequest($this->currentUser->id(), $id))->readModel;
        $missions = $this->missions->execute(new ListProjectMissionsRequest($this->currentUser->id(), $id))->readModel;
        $skills = [];
        foreach ($this->skills->execute(new ListSkillsRequest())->readModel as $skill) {
            $skills[$skill->code] = 'en' === $request->getLocale() ? $skill->labelEn : $skill->labelFr;
        }

        $data = new MissionData();
        $form = $this->createForm(MissionType::class, $data, ['skills' => array_flip($skills)]);
        $form->handleRequest($request);
        if ($missions->canManage && $form->isSubmitted() && $form->isValid()) {
            try {
                $this->publish->execute(new PublishMissionRequest($this->currentUser->id(), $id, $data->title, $data->description, (string) $data->dueOn, $data->requiredSkill));
                $this->addFlash('success', 'mission.published');

                return $this->redirectToRoute('project_show', ['id' => $id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('project/show.html.twig', ['project' => $project, 'missions' => $missions, 'form' => $form, 'skills' => $skills]);
    }
}
