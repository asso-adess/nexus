<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Structure;

use App\Application\UseCase\Mandate\EndMandate\EndMandateRequest;
use App\Application\UseCase\Mandate\EndMandate\EndMandateUseCase;
use App\Application\UseCase\Mandate\GrantDelegation\GrantDelegationRequest;
use App\Application\UseCase\Mandate\GrantDelegation\GrantDelegationUseCase;
use App\Application\UseCase\Mandate\ListStructureMandates\ListStructureMandatesRequest;
use App\Application\UseCase\Mandate\ListStructureMandates\ListStructureMandatesUseCase;
use App\Application\UseCase\Mandate\RecordMandate\RecordMandateRequest;
use App\Application\UseCase\Mandate\RecordMandate\RecordMandateUseCase;
use App\Application\UseCase\Mandate\RevokeDelegation\RevokeDelegationRequest;
use App\Application\UseCase\Mandate\RevokeDelegation\RevokeDelegationUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Domain\Exception\DomainException;
use App\Domain\ValueObject\Mandate\MandateFunction;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Functions held in a structure and delegations given from them (issue #119): recording a mandate
 * from its proof, recording its end, delegating a power and revoking a delegation.
 */
#[IsGranted('ROLE_USER')]
final class StructureMandatesController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListStructureMandatesUseCase $list,
        private readonly RecordMandateUseCase $record,
        private readonly EndMandateUseCase $end,
        private readonly GrantDelegationUseCase $delegate,
        private readonly RevokeDelegationUseCase $revoke,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/mandats', name: 'structure_mandates', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $actorId = $this->currentUser->id();
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('mandates-'.$id, $request->request->getString('_token'))) {
                throw $this->createAccessDeniedException();
            }
            $form = $request->request;
            try {
                switch ($form->getString('action')) {
                    case 'record':
                        $this->record->execute(new RecordMandateRequest($actorId, $id, $form->getString('account'), $form->getString('function'), $form->getString('basis'), $form->getString('designation_reference'), $form->getString('starts_on'), $form->getString('ends_on'), $form->getBoolean('signing_power')));
                        $this->addFlash('success', 'mandate.recorded');
                        break;
                    case 'end':
                        $this->end->execute(new EndMandateRequest($actorId, $form->getString('mandate'), $form->getString('end_reference')));
                        $this->addFlash('success', 'mandate.ended');
                        break;
                    case 'delegate':
                        $this->delegate->execute(new GrantDelegationRequest($actorId, $id, $form->getString('delegate'), $form->getString('power'), $form->getString('object'), $form->getString('delegation_reference'), $form->getString('delegation_starts_on'), $form->getString('delegation_ends_on')));
                        $this->addFlash('success', 'mandate.delegation.granted');
                        break;
                    case 'revoke':
                        $this->revoke->execute(new RevokeDelegationRequest($actorId, $form->getString('delegation')));
                        $this->addFlash('success', 'mandate.delegation.revoked');
                        break;
                }
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }

            return $this->redirectToRoute('structure_mandates', ['id' => $id]);
        }

        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;

        return $this->render('structure/mandates.html.twig', [
            'structure' => $structure,
            'register' => $this->list->execute(new ListStructureMandatesRequest($actorId, $id))->readModel,
            'functions' => array_map(static fn (MandateFunction $function): string => $function->value, MandateFunction::cases()),
        ]);
    }
}
