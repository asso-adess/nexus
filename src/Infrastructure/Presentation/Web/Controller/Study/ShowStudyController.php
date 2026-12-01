<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Study;

use App\Application\UseCase\Study\GetStudy\GetStudyRequest;
use App\Application\UseCase\Study\GetStudy\GetStudyUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ShowStudyController extends AbstractController
{
    public function __construct(
        private readonly GetStudyUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/etudes/{id}', name: 'study_show', methods: ['GET'])]
    public function __invoke(string $id): Response
    {
        return $this->render('study/show.html.twig', ['study' => $this->useCase->execute(new GetStudyRequest($this->currentUser->id(), $id))->readModel]);
    }
}
