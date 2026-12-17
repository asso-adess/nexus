<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Media;

use App\Application\UseCase\Media\ListMedia\ListMediaRequest;
use App\Application\UseCase\Media\ListMedia\ListMediaUseCase;
use App\Application\UseCase\Media\UploadMedia\UploadMediaRequest;
use App\Application\UseCase\Media\UploadMedia\UploadMediaUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Media\MediaUploadData;
use App\Infrastructure\Presentation\Web\Form\Media\MediaUploadType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * The media library of a structure: its coordinators add images for their articles.
 */
#[IsGranted('ROLE_USER')]
final class MediaLibraryController extends AbstractController
{
    public function __construct(
        private readonly ListMediaUseCase $list,
        private readonly UploadMediaUseCase $upload,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/media', name: 'media_library', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $library = $this->list->execute(new ListMediaRequest($this->currentUser->id(), $id))->readModel;
        $data = new MediaUploadData();
        $form = $this->createForm(MediaUploadType::class, $data);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid() && null !== $data->file) {
            try {
                $this->upload->execute(new UploadMediaRequest($this->currentUser->id(), $id, $data->file->getClientOriginalName(), $data->file->getContent(), $data->alt));
                $this->addFlash('success', 'media.uploaded');

                return $this->redirectToRoute('media_library', ['id' => $id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('media/library.html.twig', ['library' => $library, 'form' => $form]);
    }
}
