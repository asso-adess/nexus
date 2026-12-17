<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Project;

use App\Application\UseCase\Project\CreateProject\CreateProjectRequest;
use App\Application\UseCase\Project\CreateProject\CreateProjectUseCase;
use App\Application\UseCase\Project\ListProjects\ListProjectsRequest;
use App\Application\UseCase\Project\ListProjects\ListProjectsUseCase;
use App\Application\UseCase\Skill\ListSkills\ListSkillsRequest;
use App\Application\UseCase\Skill\ListSkills\ListSkillsUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Project\ProjectData;
use App\Infrastructure\Presentation\Web\Form\Project\ProjectType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Projects of a structure, and the form creating one (coordinators).
 */
#[IsGranted('ROLE_USER')]
final class StructureProjectsController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListProjectsUseCase $list,
        private readonly CreateProjectUseCase $create,
        private readonly ListSkillsUseCase $skills,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/projets', name: 'structure_projects', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        $board = $this->list->execute(new ListProjectsRequest($this->currentUser->id(), $id))->readModel;
        $locale = $request->getLocale();
        $choices = [];
        foreach ($this->skills->execute(new ListSkillsRequest())->readModel as $skill) {
            $choices['en' === $locale ? $skill->labelEn : $skill->labelFr] = $skill->code;
        }

        $data = new ProjectData();
        $form = $this->createForm(ProjectType::class, $data, ['skills' => $choices]);
        $form->handleRequest($request);
        if ($board->canManage && $form->isSubmitted() && $form->isValid()) {
            try {
                $project = $this->create->execute(new CreateProjectRequest($this->currentUser->id(), $id, $data->name, $data->description, $data->requiredSkills))->readModel;
                $this->addFlash('success', 'project.created');

                return $this->redirectToRoute('project_show', ['id' => $project->id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('project/list.html.twig', ['structure' => $structure, 'board' => $board, 'form' => $form, 'skills' => array_flip($choices)]);
    }
}
