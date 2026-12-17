<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Attestation;

use App\Application\UseCase\Attestation\IssueAttestation\IssueAttestationRequest;
use App\Application\UseCase\Attestation\IssueAttestation\IssueAttestationUseCase;
use App\Application\UseCase\Attestation\ListStructureAttestations\ListStructureAttestationsRequest;
use App\Application\UseCase\Attestation\ListStructureAttestations\ListStructureAttestationsUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Administrators: attestations issued by the structure, and issuing a new one.
 */
#[IsGranted('ROLE_USER')]
final class StructureAttestationsController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListStructureAttestationsUseCase $list,
        private readonly IssueAttestationUseCase $issue,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/attestations', name: 'structure_attestations', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        $attestations = $this->list->execute(new ListStructureAttestationsRequest($this->currentUser->id(), $id))->readModel;
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('issue-attestation-'.$id, $request->request->getString('_token'))) {
            try {
                $issued = $this->issue->execute(new IssueAttestationRequest($this->currentUser->id(), $id, $request->request->getString('account')))->readModel;
                $this->addFlash('success', 'attestation.issued');

                return $this->redirectToRoute('attestation_verify', ['code' => $issued->code]);
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('attestation/structure.html.twig', ['structure' => $structure, 'attestations' => $attestations]);
    }
}
