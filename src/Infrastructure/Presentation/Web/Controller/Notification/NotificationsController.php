<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Notification;

use App\Application\UseCase\Notification\GetInbox\GetInboxRequest;
use App\Application\UseCase\Notification\GetInbox\GetInboxUseCase;
use App\Application\UseCase\Notification\MarkNotificationsRead\MarkNotificationsReadRequest;
use App\Application\UseCase\Notification\MarkNotificationsRead\MarkNotificationsReadUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class NotificationsController extends AbstractController
{
    public function __construct(
        private readonly GetInboxUseCase $inbox,
        private readonly MarkNotificationsReadUseCase $markRead,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/mon-espace/notifications', name: 'notifications', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('notifications', $request->request->getString('_token'))) {
            $id = $request->request->getString('notification');
            $this->markRead->execute(new MarkNotificationsReadRequest($this->currentUser->id(), '' === $id ? null : $id));

            return $this->redirectToRoute('notifications');
        }

        return $this->render('notification/inbox.html.twig', ['inbox' => $this->inbox->execute(new GetInboxRequest($this->currentUser->id()))->readModel]);
    }
}
