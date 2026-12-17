<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Activity;

use App\Application\UseCase\Activity\AddActivityEntry\AddActivityEntryRequest;
use App\Application\UseCase\Activity\AddActivityEntry\AddActivityEntryUseCase;
use App\Application\UseCase\Activity\GetActivityLog\GetActivityLogRequest;
use App\Application\UseCase\Activity\GetActivityLog\GetActivityLogUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Activity\ActivityEntryData;
use App\Infrastructure\Presentation\Web\Form\Activity\ActivityEntryType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ActivityLogController extends AbstractController
{
    public function __construct(
        private readonly GetActivityLogUseCase $log,
        private readonly AddActivityEntryUseCase $add,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/mon-espace/journal', name: 'activity_log', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $data = new ActivityEntryData();
        $form = $this->createForm(ActivityEntryType::class, $data);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->add->execute(new AddActivityEntryRequest($this->currentUser->id(), (string) $data->day, $data->title, $data->minutes));
                $this->addFlash('success', 'activity.added');

                return $this->redirectToRoute('activity_log');
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('activity/log.html.twig', ['log' => $this->log->execute(new GetActivityLogRequest($this->currentUser->id()))->readModel, 'form' => $form]);
    }
}
