<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Document;

use App\Application\UseCase\Document\CreateDocument\CreateDocumentRequest;
use App\Application\UseCase\Document\CreateDocument\CreateDocumentUseCase;
use App\Application\UseCase\Document\ListStructureDocuments\ListStructureDocumentsRequest;
use App\Application\UseCase\Document\ListStructureDocuments\ListStructureDocumentsUseCase;
use App\Application\UseCase\Structure\GetStructure\GetStructureRequest;
use App\Application\UseCase\Structure\GetStructure\GetStructureUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Document\DocumentData;
use App\Infrastructure\Presentation\Web\Form\Document\DocumentType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * The documents of a structure (LOT 01, step 6): those in force for its members; all of them, and
 * the registration of a new one, for its coordinators and administrators.
 */
#[IsGranted('ROLE_USER')]
final class StructureDocumentsController extends AbstractController
{
    public function __construct(
        private readonly GetStructureUseCase $getStructure,
        private readonly ListStructureDocumentsUseCase $list,
        private readonly CreateDocumentUseCase $create,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/documents', name: 'structure_documents', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $structure = $this->getStructure->execute(new GetStructureRequest($id))->readModel;
        $documents = $this->list->execute(new ListStructureDocumentsRequest($this->currentUser->id(), $id));

        $data = new DocumentData();
        $form = $this->createForm(DocumentType::class, $data);
        $form->handleRequest($request);
        if ($documents->manages && $form->isSubmitted() && $form->isValid()) {
            try {
                $created = $this->create->execute(new CreateDocumentRequest($this->currentUser->id(), $id, $data->reference, $data->title, $data->classification, $data->content))->readModel;
                $this->addFlash('success', 'document.created');

                return $this->redirectToRoute('document_show', ['id' => $created->id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('document/list.html.twig', [
            'structure' => $structure,
            'documents' => $documents->readModel,
            'manages' => $documents->manages,
            'form' => $form,
        ]);
    }
}
