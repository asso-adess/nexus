<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Exercise;

use App\Application\UseCase\Exercise\RecordLesson\RecordLessonRequest;
use App\Application\UseCase\Exercise\RecordLesson\RecordLessonUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Exercise\LessonData;
use App\Infrastructure\Presentation\Web\Form\Exercise\LessonType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class RecordLessonController extends AbstractController
{
    public function __construct(
        private readonly RecordLessonUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/exercices/{id}/retex', name: 'exercise_record_lesson', methods: ['POST'])]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        $data = new LessonData();
        $form = $this->createForm(LessonType::class, $data);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->useCase->execute(new RecordLessonRequest($this->currentUser->id(), $id, $data->kind, $data->content));
                $this->addFlash('success', 'exercise.lesson.recorded');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->redirectToRoute('exercise_show', ['id' => $id]);
    }
}
