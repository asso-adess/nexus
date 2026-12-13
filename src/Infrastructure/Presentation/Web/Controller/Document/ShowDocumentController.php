<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Document;

use App\Application\UseCase\Document\GetDocument\GetDocumentRequest;
use App\Application\UseCase\Document\GetDocument\GetDocumentUseCase;
use App\Application\UseCase\Document\PrepareDocumentVersion\PrepareDocumentVersionRequest;
use App\Application\UseCase\Document\PrepareDocumentVersion\PrepareDocumentVersionUseCase;
use App\Application\UseCase\Document\RenameDocument\RenameDocumentRequest;
use App\Application\UseCase\Document\RenameDocument\RenameDocumentUseCase;
use App\Application\UseCase\Document\ReviseDocumentVersion\ReviseDocumentVersionRequest;
use App\Application\UseCase\Document\ReviseDocumentVersion\ReviseDocumentVersionUseCase;
use App\Domain\Exception\DomainException;
use App\Domain\ReadModel\Document\DocumentDetails;
use App\Domain\ReadModel\Document\DocumentVersionDetails;
use App\Infrastructure\Presentation\Web\Form\Document\DocumentData;
use App\Infrastructure\Presentation\Web\Form\Document\DocumentType;
use App\Infrastructure\Presentation\Web\Form\Document\DocumentVersionData;
use App\Infrastructure\Presentation\Web\Form\Document\DocumentVersionType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * A document: its text in force; for its coordinators and administrators, its versions, its
 * history, and the forms to rename it and to write its preparatory version.
 */
#[IsGranted('ROLE_USER')]
final class ShowDocumentController extends AbstractController
{
    public function __construct(
        private readonly GetDocumentUseCase $get,
        private readonly RenameDocumentUseCase $rename,
        private readonly PrepareDocumentVersionUseCase $prepare,
        private readonly ReviseDocumentVersionUseCase $revise,
        private readonly CurrentUser $currentUser,
        private readonly FormFactoryInterface $forms,
    ) {}

    #[Route('/documents/{id}', name: 'document_show', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $actorId = $this->currentUser->id();
        $document = $this->get->execute(new GetDocumentRequest($actorId, $id))->readModel;
        $preparatory = self::preparatory($document);

        $naming = new DocumentData();
        $naming->reference = $document->reference;
        $naming->title = $document->title;
        $naming->classification = $document->classification;
        $renameForm = $this->forms->createNamed('rename', DocumentType::class, $naming, ['with_content' => false]);
        $text = new DocumentVersionData();
        $text->content = $preparatory->content ?? $document->inForce->content ?? '';
        $versionForm = $this->forms->createNamed('version', DocumentVersionType::class, $text);

        if ($document->managed) {
            $renameForm->handleRequest($request);
            $versionForm->handleRequest($request);
            try {
                if ($renameForm->isSubmitted() && $renameForm->isValid()) {
                    $this->rename->execute(new RenameDocumentRequest($actorId, $id, $naming->reference, $naming->title, $naming->classification));
                    $this->addFlash('success', 'document.renamed');

                    return $this->redirectToRoute('document_show', ['id' => $id]);
                }
                if ($versionForm->isSubmitted() && $versionForm->isValid()) {
                    if (null === $preparatory) {
                        $this->prepare->execute(new PrepareDocumentVersionRequest($actorId, $id, $text->content));
                    } else {
                        $this->revise->execute(new ReviseDocumentVersionRequest($actorId, $preparatory->id, $text->content));
                    }
                    $this->addFlash('success', 'document.version_saved');

                    return $this->redirectToRoute('document_show', ['id' => $id]);
                }
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('document/show.html.twig', [
            'document' => $document,
            'preparatory' => $preparatory,
            'rename_form' => $renameForm,
            'version_form' => $versionForm,
        ]);
    }

    private static function preparatory(DocumentDetails $document): ?DocumentVersionDetails
    {
        foreach ($document->versions as $version) {
            if ('preparatory' === $version->status) {
                return $version;
            }
        }

        return null;
    }
}
