<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Structure;

use App\Application\UseCase\Membership\ApplyForMembership\ApplyForMembershipRequest;
use App\Application\UseCase\Membership\ApplyForMembership\ApplyForMembershipUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ApplyController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ApplyForMembershipUseCase $apply,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/adherer', name: 'structure_apply', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('apply-'.$id, $request->request->getString('_token'))) {
            try {
                $this->apply->execute(new ApplyForMembershipRequest($this->currentUser->id(), $id, $request->request->getString('motivation')));
                $this->addFlash('success', 'membership.applied');

                return $this->redirectToRoute('my_space');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('structure/apply.html.twig', ['structure' => $structure]);
    }
}
