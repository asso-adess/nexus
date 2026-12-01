<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Project;

use App\Application\UseCase\Project\GetProject\GetProjectRequest;
use App\Application\UseCase\Project\GetProject\GetProjectUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ShowProjectController extends AbstractController
{
    public function __construct(
        private readonly GetProjectUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/projets/{id}', name: 'project_show', methods: ['GET'])]
    public function __invoke(string $id): Response
    {
        return $this->render('project/show.html.twig', ['project' => $this->useCase->execute(new GetProjectRequest($this->currentUser->id(), $id))->readModel]);
    }
}
