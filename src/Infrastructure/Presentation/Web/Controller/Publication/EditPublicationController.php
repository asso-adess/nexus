<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\EditPublication\EditPublicationRequest;
use App\Application\UseCase\Publication\EditPublication\EditPublicationUseCase;
use App\Application\UseCase\Publication\GetPublication\GetPublicationRequest;
use App\Application\UseCase\Publication\GetPublication\GetPublicationUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Publication\PublicationData;
use App\Infrastructure\Presentation\Web\Form\Publication\PublicationType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * A coordinator revises an article and browses its versions.
 */
#[IsGranted('ROLE_USER')]
final class EditPublicationController extends AbstractController
{
    public function __construct(
        private readonly GetPublicationUseCase $get,
        private readonly EditPublicationUseCase $edit,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{structureId}/publications/{id}', name: 'publication_edit', methods: ['GET', 'POST'])]
    public function __invoke(string $structureId, string $id, Request $request): Response
    {
        $editor = $this->get->execute(new GetPublicationRequest($this->currentUser->id(), $id))->readModel;
        $publication = $editor->managed->publication;
        $categories = [];
        foreach ($editor->categories as $category) {
            $categories[$category->name] = $category->id;
        }
        $data = PublicationData::of($publication);
        $form = $this->createForm(PublicationType::class, $data, ['categories' => $categories, 'media' => StructurePublicationsController::mediaChoices($editor->media), 'editing' => true]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->edit->execute(new EditPublicationRequest($this->currentUser->id(), $id, $data->title, '', $data->slug, $data->metaTitle, $data->metaDescription, $data->categoryId, StructurePublicationsController::tags($data->tags), $data->filledBlocks() ?? [], $data->excerpt, $data->coverId));
                $this->addFlash('success', 'publication.revised');

                return $this->redirectToRoute('publication_edit', ['structureId' => $structureId, 'id' => $id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('publication/edit.html.twig', ['editor' => $editor, 'structureId' => $structureId, 'form' => $form]);
    }
}
