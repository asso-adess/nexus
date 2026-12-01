<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Study;

use App\Application\UseCase\Study\ListStudies\ListStudiesRequest;
use App\Application\UseCase\Study\ListStudies\ListStudiesUseCase;
use App\Application\UseCase\Study\OpenStudy\OpenStudyRequest;
use App\Application\UseCase\Study\OpenStudy\OpenStudyUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Study\StudyData;
use App\Infrastructure\Presentation\Web\Form\Study\StudyType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Studies of a structure; coordinators open new ones here.
 */
#[IsGranted('ROLE_USER')]
final class StructureStudiesController extends AbstractController
{
    public function __construct(
        private readonly ListStudiesUseCase $list,
        private readonly OpenStudyUseCase $open,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/etudes', name: 'structure_studies', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $board = $this->list->execute(new ListStudiesRequest($this->currentUser->id(), $id))->readModel;
        $data = new StudyData();
        $form = $this->createForm(StudyType::class, $data);
        $form->handleRequest($request);
        if ($board->canOpen && $form->isSubmitted() && $form->isValid()) {
            try {
                $study = $this->open->execute(new OpenStudyRequest($this->currentUser->id(), $id, $data->title, $data->problem))->readModel;
                $this->addFlash('success', 'study.opened');

                return $this->redirectToRoute('study_show', ['id' => $study->id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('study/list.html.twig', ['board' => $board, 'form' => $form]);
    }
}
