<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Structure;

use App\Application\UseCase\Habilitation\GrantHabilitation\GrantHabilitationRequest;
use App\Application\UseCase\Habilitation\GrantHabilitation\GrantHabilitationUseCase;
use App\Application\UseCase\Habilitation\ListStructureHabilitations\ListStructureHabilitationsRequest;
use App\Application\UseCase\Habilitation\ListStructureHabilitations\ListStructureHabilitationsUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Habilitation\GrantHabilitationData;
use App\Infrastructure\Presentation\Web\Form\Habilitation\GrantHabilitationType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Members of a structure (coordinators and administrators), and the form giving a role (administrators).
 */
#[IsGranted('ROLE_USER')]
final class StructureMembersController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListStructureHabilitationsUseCase $listMembers,
        private readonly GrantHabilitationUseCase $grant,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/membres', name: 'structure_members', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        $members = $this->listMembers->execute(new ListStructureHabilitationsRequest($this->currentUser->id(), $id))->readModel;

        $data = new GrantHabilitationData();
        $form = $this->createForm(GrantHabilitationType::class, $data);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->grant->execute(new GrantHabilitationRequest($this->currentUser->id(), $id, $data->email, $data->role));
                $this->addFlash('success', 'habilitation.granted');

                return $this->redirectToRoute('structure_members', ['id' => $id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('structure/members.html.twig', ['structure' => $structure, 'members' => $members, 'form' => $form]);
    }
}
