<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\ListStructurePublications\ListStructurePublicationsRequest;
use App\Application\UseCase\Publication\ListStructurePublications\ListStructurePublicationsUseCase;
use App\Application\UseCase\Publication\WritePublication\WritePublicationRequest;
use App\Application\UseCase\Publication\WritePublication\WritePublicationUseCase;
use App\Domain\Exception\DomainException;
use App\Domain\ReadModel\Media\MediaView;
use App\Infrastructure\Presentation\Web\Form\Publication\BlogCategoryData;
use App\Infrastructure\Presentation\Web\Form\Publication\BlogCategoryType;
use App\Infrastructure\Presentation\Web\Form\Publication\PublicationData;
use App\Infrastructure\Presentation\Web\Form\Publication\PublicationType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Intl\Languages;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * News items of a structure's public site: coordinators write, administrators publish.
 */
#[IsGranted('ROLE_USER')]
final class StructurePublicationsController extends AbstractController
{
    public function __construct(
        private readonly ListStructurePublicationsUseCase $list,
        private readonly WritePublicationUseCase $write,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/publications', name: 'structure_publications', methods: ['GET', 'POST'])]
    public function __invoke(string $id, Request $request): Response
    {
        $board = $this->list->execute(new ListStructurePublicationsRequest($this->currentUser->id(), $id))->readModel;
        $languages = [];
        foreach ($board->languages as $code) {
            $languages[Languages::getName($code, $request->getLocale())] = $code;
        }
        $categories = [];
        foreach ($board->categories as $category) {
            $categories[$category->name] = $category->id;
        }
        $data = new PublicationData();
        $form = $this->createForm(PublicationType::class, $data, ['languages' => $languages, 'categories' => $categories, 'media' => self::mediaChoices($board->media)]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->write->execute(new WritePublicationRequest($this->currentUser->id(), $id, (string) $data->language, $data->title, $data->body, $data->slug, $data->metaTitle, $data->metaDescription, $data->categoryId, self::tags($data->tags), null, $data->excerpt, $data->coverId));
                $this->addFlash('success', 'publication.written');

                return $this->redirectToRoute('structure_publications', ['id' => $id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        $categoryForm = $board->canPublish
            ? $this->createForm(BlogCategoryType::class, new BlogCategoryData(), ['languages' => $languages, 'action' => $this->generateUrl('blog_category_create', ['id' => $id])])->createView()
            : null;

        return $this->render('publication/board.html.twig', ['board' => $board, 'form' => $form, 'categoryForm' => $categoryForm]);
    }

    /**
     * Images of the library offered in the form, by their alternative text.
     *
     * @param list<MediaView> $media
     *
     * @return array<string, string>
     */
    public static function mediaChoices(array $media): array
    {
        $choices = [];
        foreach ($media as $image) {
            $choices[\sprintf('%s (%s)', $image->alt, $image->fileName)] = $image->id;
        }

        return $choices;
    }

    /**
     * @return list<string>
     */
    public static function tags(?string $tags): array
    {
        return array_values(array_filter(array_map(trim(...), explode(',', (string) $tags)), static fn (string $tag): bool => '' !== $tag));
    }
}
