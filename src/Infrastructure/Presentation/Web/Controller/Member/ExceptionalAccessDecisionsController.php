<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Member;

use App\Application\UseCase\ExceptionalAccess\DecideExceptionalAccess\DecideExceptionalAccessRequest;
use App\Application\UseCase\ExceptionalAccess\DecideExceptionalAccess\DecideExceptionalAccessUseCase;
use App\Application\UseCase\ExceptionalAccess\ListExceptionalAccesses\ListExceptionalAccessesRequest;
use App\Application\UseCase\ExceptionalAccess\ListExceptionalAccesses\ListExceptionalAccessesUseCase;
use App\Application\UseCase\ExceptionalAccess\RevokeExceptionalAccess\RevokeExceptionalAccessRequest;
use App\Application\UseCase\ExceptionalAccess\RevokeExceptionalAccess\RevokeExceptionalAccessUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * The competent authority of a structure (its president, or an express delegate) approves or
 * rejects the exceptional accesses asked on it, ends one early, and reads their uses (issue #120).
 */
#[IsGranted('ROLE_USER')]
final class ExceptionalAccessDecisionsController extends AbstractController
{
    public function __construct(
        private readonly ListExceptionalAccessesUseCase $list,
        private readonly DecideExceptionalAccessUseCase $decide,
        private readonly RevokeExceptionalAccessUseCase $revoke,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/acces-exceptionnels/decisions', name: 'exceptional_access_decisions', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $actorId = $this->currentUser->id();
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('exceptional-access-decision', $request->request->getString('_token'))) {
                throw $this->createAccessDeniedException();
            }
            $accessId = $request->request->getString('access');
            try {
                switch ($request->request->getString('action')) {
                    case 'approve':
                    case 'reject':
                        $approve = 'approve' === $request->request->getString('action');
                        $this->decide->execute(new DecideExceptionalAccessRequest($actorId, $accessId, $approve));
                        $this->addFlash('success', $approve ? 'exceptional_access.approved' : 'exceptional_access.rejected');
                        break;
                    case 'revoke':
                        $this->revoke->execute(new RevokeExceptionalAccessRequest($actorId, $accessId));
                        $this->addFlash('success', 'exceptional_access.revoked');
                        break;
                }
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }

            return $this->redirectToRoute('exceptional_access_decisions');
        }

        return $this->render('member/exceptional_access_decisions.html.twig', [
            'accesses' => $this->list->execute(new ListExceptionalAccessesRequest($actorId))->readModel->items,
        ]);
    }
}
